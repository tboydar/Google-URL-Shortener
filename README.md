# Google URL Shortener for PHP

This fork preserves [Sophy Prak’s PHP wrapper](https://github.com/sophy/Google-URL-Shortener) for the former Google URL Shortener API. [Google retired the API in 2019](https://developers.googleblog.com/transitioning-google-url-shortener-to-firebase-dynamic-links/).

## Read the example offline

[GoogleURL.php](GoogleURL.php) shows how the original client constructed requests for shortening URLs, expanding short links and reading click counts. The wrapper keeps its original MIT notice.

```sh
php -l GoogleURL.php
php example.php
```

[The command-line example](example.php) loads the class and prints a status message. It makes no requests and needs no credentials.

## Inspect the legacy response shape without making a request

The client calls [`json_decode`](https://www.php.net/manual/en/function.json-decode.php) without requesting associative arrays. This standalone PHP example uses a synthetic response to show why the wrapper reads properties with `->`.

```sh
php -r '
$data = json_decode("{\"analytics\":{\"allTime\":{\"longUrlClicks\":12,\"shortUrlClicks\":5}}}");
echo $data->analytics->allTime->longUrlClicks, " / ",
     $data->analytics->allTime->shortUrlClicks, PHP_EOL;
'
```

The output is `12 / 5`. In [the wrapper](GoogleURL.php), `getLongUrlCliks()` uses the first field and `getShortUrlClicks()` uses the second. The spelling `Cliks` matches this revision. Both methods depend on the short URL stored by a preceding `shorten()` or `expand()` call. The example above bypasses that state and needs no API key.
