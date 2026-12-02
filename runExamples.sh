#!/bin/bash -eufx

php src/examples/toJSON.php example/manual.xml > example/manual.json
php src/examples/toCode.php example/manual.xml iface src/examples/filter/renderable.php > example/iface.php
php src/examples/toCode.php example/manual.xml base src/examples/filter/renderable.php > example/base.php
php src/examples/fromJSON.php example/manual.json
php ./README.example.php
php -d memory_limit=1G ./README.example-diff.php
php -d memory_limit=1G ./src/examples/loopback.php example/manual.xml
