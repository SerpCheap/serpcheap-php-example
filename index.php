<?php

require __DIR__ . '/vendor/autoload.php';

use SerpCheap\Client;
use SerpCheap\SerpCheapException;

$apiKey = getenv('SERPCHEAP_API_KEY');
if (!$apiKey) {
    fwrite(STDERR, "Set SERPCHEAP_API_KEY (get one at https://app.serp.cheap).\n");
    exit(1);
}

$client = new Client($apiKey);

try {
    $res = $client->search('best running shoes', ['gl' => 'us']);
} catch (SerpCheapException $e) {
    fwrite(STDERR, "serp.cheap error [{$e->errorCode}]: {$e->getMessage()}\n");
    exit(1);
}

printf("Top results for \"%s\":\n\n", $res->search);
foreach ($res->organic as $r) {
    printf("%2d. %s\n    %s\n", $r->position, $r->title, $r->link);
}
