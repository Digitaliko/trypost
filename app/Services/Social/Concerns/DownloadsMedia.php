<?php

declare(strict_types=1);

namespace App\Services\Social\Concerns;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Throwable;

trait DownloadsMedia
{
    /**
     * Put a media item's bytes in $destination. Our own files are read from the
     * storage disk, never over HTTP: the public URL can sit behind a login wall
     * (Cloudflare Access) that answers 200 with an HTML page, which would be
     * uploaded to the network as the "media". Only an item the disk does not
     * hold falls back to HTTP, and that response must be real bytes: not empty,
     * not text/html.
     *
     * Returns null on success, else a short reason for the caller to wrap in its
     * own publish exception.
     *
     * @param  object{path?: string, url?: string}  $media
     */
    protected function downloadMediaToFile(object $media, string $destination): ?string
    {
        $path = (string) ($media->path ?? '');

        if ($path !== '') {
            try {
                $source = Storage::exists($path) ? Storage::readStream($path) : null;
            } catch (Throwable) {
                $source = null;
            }

            if (is_resource($source)) {
                $target = fopen($destination, 'wb');

                if ($target === false) {
                    fclose($source);

                    return 'could not open the temp file';
                }

                stream_copy_to_stream($source, $target);
                fclose($source);
                fclose($target);

                clearstatcache(true, $destination);

                return filesize($destination) > 0 ? null : 'the stored file is empty';
            }
        }

        $response = Http::withOptions(['sink' => $destination])->timeout(600)->get((string) ($media->url ?? ''));

        if ($response->failed()) {
            return 'HTTP '.$response->status();
        }

        if (str_contains(strtolower((string) $response->header('Content-Type')), 'text/html')) {
            return 'the response was an HTML page, not the media file';
        }

        clearstatcache(true, $destination);

        return is_file($destination) && filesize($destination) > 0 ? null : 'the response was empty';
    }
}
