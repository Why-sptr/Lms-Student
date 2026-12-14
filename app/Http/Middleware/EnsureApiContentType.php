<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use JsonException;
use RuntimeException;
use Symfony\Component\HttpFoundation\File\UploadedFile as SymfonyUploadedFile;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiContentType
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->hasBody($request)) {
            return $next($request);
        }

        $contentType = strtolower(trim(explode(';', (string) $request->header('Content-Type'))[0]));
        $isFormRequest = \in_array($contentType, [
            'application/x-www-form-urlencoded',
            'multipart/form-data',
        ], true);

        if (! $request->isJson() && ! $isFormRequest) {
            return ApiResponse::error('Content-Type tidak didukung.', 415);
        }

        if ($request->isJson()) {
            try {
                $payload = json_decode($request->getContent(), flags: JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                return ApiResponse::error('Format JSON tidak valid.', 400, [
                    'body' => ['Body harus berisi JSON yang valid.'],
                ]);
            }

            if (! \is_array($payload) && ! $payload instanceof \stdClass) {
                return ApiResponse::error('Format JSON tidak valid.', 400, [
                    'body' => ['Body JSON harus berupa object atau array.'],
                ]);
            }
        }

        if (
            $contentType === 'multipart/form-data'
            && $request->isMethod('PUT')
            && $request->request->count() === 0
            && $request->files->count() === 0
        ) {
            $boundary = $this->extractBoundary((string) $request->header('Content-Type'));
            if ($boundary === null) {
                return ApiResponse::error('Format Form Data tidak valid.', 400, [
                    'body' => ['Boundary multipart tidak valid.'],
                ]);
            }

            $temporaryFiles = [];

            try {
                $payload = $this->parseMultipartBody($request->getContent(), $boundary, $temporaryFiles);
                if ($payload === null) {
                    return ApiResponse::error('Format Form Data tidak valid.', 400, [
                        'body' => ['Body multipart tidak valid.'],
                    ]);
                }

                $request->request->add($payload['fields']);
                $request->files->add($payload['files']);

                return $next($request);
            } finally {
                foreach ($temporaryFiles as $temporaryFile) {
                    if (is_file($temporaryFile) && ! unlink($temporaryFile)) {
                        Log::warning('Unable to remove temporary multipart upload.', [
                            'file_path' => $temporaryFile,
                        ]);
                    }
                }
            }
        }

        return $next($request);
    }

    private function extractBoundary(string $contentType): ?string
    {
        if (! preg_match('/(?:^|;)\s*boundary=(?:"([^"]+)"|([^;\s]+))/i', $contentType, $matches)) {
            return null;
        }

        $boundary = ($matches[1] ?? '') !== '' ? $matches[1] : ($matches[2] ?? '');

        return $boundary !== ''
            && \strlen($boundary) <= 200
            && ! str_contains($boundary, "\r")
            && ! str_contains($boundary, "\n")
            ? $boundary
            : null;
    }

    private function parseMultipartBody(string $body, string $boundary, array &$temporaryFiles): ?array
    {
        $delimiter = '--'.$boundary;
        if (! str_starts_with($body, $delimiter)) {
            return null;
        }

        $fields = [];
        $files = [];
        $closed = false;

        foreach (\array_slice(explode($delimiter, $body), 1) as $part) {
            if (str_starts_with($part, '--')) {
                $closed = true;
                break;
            }

            if (! str_starts_with($part, "\r\n")) {
                return null;
            }

            $part = substr($part, 2);
            $headerEnd = strpos($part, "\r\n\r\n");
            if ($headerEnd === false) {
                return null;
            }

            $headers = substr($part, 0, $headerEnd);
            $content = substr($part, $headerEnd + 4);
            if (! str_ends_with($content, "\r\n")) {
                return null;
            }
            $content = substr($content, 0, -2);

            if (! preg_match('/^Content-Disposition:\s*form-data;(.*)$/mi', $headers, $disposition)) {
                return null;
            }
            if (! preg_match('/\bname="([^"]*)"/i', $disposition[1], $nameMatch)) {
                return null;
            }

            $name = stripcslashes($nameMatch[1]);
            if (preg_match('/\bfilename="([^"]*)"/i', $disposition[1], $filenameMatch)) {
                $filename = basename(str_replace('\\', '/', stripcslashes($filenameMatch[1])));
                if ($filename === '') {
                    continue;
                }

                $temporaryFile = tempnam(sys_get_temp_dir(), 'lms-api-upload-');
                if ($temporaryFile === false) {
                    throw new RuntimeException('Unable to create temporary multipart upload.');
                }
                $temporaryFiles[] = $temporaryFile;

                if (file_put_contents($temporaryFile, $content, LOCK_EX) !== \strlen($content)) {
                    throw new RuntimeException('Unable to write temporary multipart upload.');
                }

                $mimeType = 'application/octet-stream';
                if (preg_match('/^Content-Type:\s*([^\r\n]+)/mi', $headers, $mimeMatch)) {
                    $mimeType = trim($mimeMatch[1]);
                }

                $files[$name] = UploadedFile::createFromBase(
                    new SymfonyUploadedFile(
                        $temporaryFile,
                        $filename,
                        $mimeType,
                        UPLOAD_ERR_OK,
                        true
                    ),
                    true
                );
            } else {
                $fields[$name] = $content;
            }
        }

        if (! $closed) {
            return null;
        }

        return [
            'fields' => $fields,
            'files' => $files,
        ];
    }

    private function hasBody(Request $request): bool
    {
        return $request->getContent() !== ''
            || $request->request->count() > 0
            || $request->files->count() > 0;
    }
}
