# http-codes

PHP library for easily accessing HTTP Status codes.

# Table of Contents
* [Installation](#installation)
* [Usage](#usage)
* [Full reference](#full-reference)
* [License](#license)

# Installation
Composer
```
composer require simple-as-fuck/http-codes
```

# Usage
The codes are HttpCode enum values
```php
use SimpleAsFuck\HttpCodes\Data\HttpCode;

echo HttpCode::Ok->value; // 200
```

# Full reference
All the available status codes and the names they are accessible under [enum](../src/Data/HttpCode.php).

# License
MIT
