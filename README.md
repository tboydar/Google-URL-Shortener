# Google URL Shortener for PHP

This fork preserves [Sophy Prak’s PHP wrapper](https://github.com/sophy/Google-URL-Shortener) for the former Google URL Shortener API. [Google retired the API in 2019](https://developers.googleblog.com/transitioning-google-url-shortener-to-firebase-dynamic-links/).

## Read the example offline

[GoogleURL.php](GoogleURL.php) shows how the original client constructed requests for shortening URLs, expanding short links and reading click counts. The wrapper keeps its original MIT notice.

```sh
php -l GoogleURL.php
php example.php
```

[The command-line example](example.php) loads the class and prints a status message. It makes no requests and needs no credentials.
