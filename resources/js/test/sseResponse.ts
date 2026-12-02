/**
 * A streaming `Response` whose body enqueues each chunk, UTF-8 encoded, in
 * order. With `failWith`, the stream errors after the last chunk, so the
 * reader's next `read()` rejects with it (an aborted request).
 */
export function sseResponse(
    chunks: string[],
    init?: ResponseInit,
    failWith?: unknown,
): Response {
    const encoder = new TextEncoder();

    const queue = [...chunks];

    // Pull-based: erroring a stream drops what is still queued, so the
    // failure only comes once the reader has taken every chunk.
    const body = new ReadableStream<Uint8Array>({
        pull(controller) {
            const next = queue.shift();

            if (next !== undefined) {
                controller.enqueue(encoder.encode(next));
            } else if (failWith === undefined) {
                controller.close();
            } else {
                controller.error(failWith);
            }
        },
    });

    return new Response(body, {
        headers: { 'Content-Type': 'text/event-stream' },
        ...init,
    });
}

/** One AG-UI frame: `data: {json}` and the blank line that ends it. */
export function frame(event: Record<string, unknown>): string {
    return `data: ${JSON.stringify(event)}\n\n`;
}
