<?php
declare(strict_types=1);

use Symfony\Component\HttpFoundation\Response;

test('Controllers return json', function (string $url) {
    $client = static::createClient();
    $client->request('GET', $url);

    $this->assertResponseIsSuccessful(sprintf('The %s public URL loads correctly', $url));
    $this->assertResponseStatusCodeSame(expectedCode: Response::HTTP_OK);
    $this->assertResponseHeaderSame(headerName: 'Content-Type', expectedValue: 'application/json');
})
    ->with(static function (): ?Generator {
        yield ['/health-check'];
        yield ['/hello-world'];
    });
