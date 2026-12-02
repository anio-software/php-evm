# 🐘 EVM - Easy Virtual Manual

EVM is a small library that makes it easy to access the official PHP manual programmatically.
EVM provides an object-oriented API for navigating the PHP manual and inspecting definitions, parameters, and types.

> [!WARNING]
> This project and its API are a work in progress. The API is currently **NOT stable** and may change at any time without notice.
> Do not rely on it in production environments.

## Quick Start

Install the library using [composer](https://getcomposer.org):

    php composer.phar require anio-software/evm

## Examples

The examples below assume you already have the [PHP's documentation in XML format](https://doc.php.net/guide/local-setup.md).

### ⚙️ Example: inspect PHP functions

The following example demonstrates how to retrieve a function and inspect its signature and parameters:

```php
<?php

use AnioSoftware\EVM as EVM;

require_once __DIR__."/src/evm/index.php";

// Load the PHP manual.
$result = EVM\load(
	EVM\EVMOptions::default(),
	new EVM\Loader\XMLv0\Loader(
		manualPath: __DIR__."/example/manual.xml"
	)
);

// Retrieve a function from the manual.
$function = $result->phpManual->getIndex()->getFunctions()["\\strpos"];

// Print the function signature.
echo "Signature: ".$function->renderSignature()."\n\n";

// Inspect its parameters.
foreach ($function->getParameters() as $parameter) {
	echo "Parameter: \$".$parameter->name;

	if ($parameter->isOptional()) {
		echo " (optional)";
	}

	echo " of type '".$parameter->type->render()."'";

	if ($parameter->initializer !== NULL) {
		echo " with initializer = ".$parameter->initializer->render();
	}

	echo "\n";
}

// Inspect the return type.
$returnType = $function->returnType;

echo "\nReturns: ".$returnType->render()."\n";

if ($returnType instanceof EVM\PHP\PHPUnionType) {
	echo "\n";

	foreach ($returnType->getTypeMembers() as $member) {
		echo "Union type member: ".$member->render()."\n";
	}
}
```

Example output:

```
Signature: strpos(string $haystack, string $needle, int $offset = 0): false|int

Parameter: $haystack of type 'string'
Parameter: $needle of type 'string'
Parameter: $offset (optional) of type 'int' with initializer = 0

Returns: false|int

Union type member: false
Union type member: int
```

This example illustrates how EVM exposes PHP manual definitions as objects, allowing applications to inspect function signatures, parameter types, default values, and return types without having to parse the XML documentation themselves.

### 🔍 Example: show changes between two manual.xml files

```php
<?php

use AnioSoftware\EVM as EVM;

require_once __DIR__."/src/evm/index.php";

// Load the PHP manuals.
$result1 = EVM\load(
	EVM\EVMOptions::default(),
	new EVM\Loader\XMLv0\Loader(
		manualPath: __DIR__."/example/manual.xml"
	)
);

$result2 = EVM\load(
	EVM\EVMOptions::default(),
	new EVM\Loader\XMLv0\Loader(
		manualPath: __DIR__."/example/manual2.xml"
	)
);

// Compute diff
$diff = $result1->phpManual->getIndex()->diff(
	$result2->phpManual->getIndex()
);

foreach ($diff->removed as $definition) {
	echo red("-")." definition ".prettyDefName($definition, "\\red")." was removed\n";
}

foreach ($diff->added as $definition) {
	echo green("+")." definition ".prettyDefName($definition, "\\green")." was added\n";
}

foreach ($diff->modified as $definition) {
	echo yellow("*")." definition ".prettyDefName($definition->after, "\\yellow")." was modified:\n\n";

	$diff = $definition->getDiff();

	foreach ($diff->removed as $key => $value) {
		echo "    ".red("-")." property ".red($key)." was removed\n";
	}

	foreach ($diff->added as $key => $value) {
		echo "    ".green("+")." property ".green($key)." was added\n";
	}

	foreach ($diff->modified as $key => $value) {
		echo "    ".yellow("*")." property ".yellow($key)." was modified\n";
	}

	echo "\n";
}

function prettyDefName(EVM\PHP\PHPDefinition $def, callable $colorize): string {
	return ($colorize)(
		$def->getFullyQualifiedName()
	)." ".\gray("(".$def->getDefinitionKind()->name.")");
}

function colorize(int $colorSequence, string $str): string {
	return \posix_isatty(\STDOUT) ? "\033[".$colorSequence."m".$str."\033[0m" : $str;
}

function gray(string $str): string {
	return colorize(90, $str);
}

function red(string $str): string {
	return colorize(31, $str);
}

function green(string $str): string {
	return colorize(32, $str);
}

function yellow(string $str): string {
	return colorize(33, $str);
}
```

This generates output like:

```
- definition \pg_service (kFunction) was removed
+ definition \Time\Duration (kClass) was added
+ definition \Time\TimeException (kClass) was added
+ definition \POSIX_SC_OPEN_MAX (kConstant) was added
+ definition \CURLOPT_SSL_SIGNATURE_ALGORITHMS (kConstant) was added
+ definition \clamp (kFunction) was added
+ definition \curl_multi_get_handles (kFunction) was added
* definition \oci_set_call_timeout (kFunction) was modified:

    * property @reference.id was modified

* definition \ltrim (kFunction) was modified:

    * property #parameters[1][#initializer][@expression.sourceCode] was modified
    * property #parameters[1][#initializer][@literal.value] was modified

* definition \rtrim (kFunction) was modified:

    * property #parameters[1][#initializer][@expression.sourceCode] was modified
    * property #parameters[1][#initializer][@literal.value] was modified

* definition \trim (kFunction) was modified:

    * property #parameters[1][#initializer][@expression.sourceCode] was modified
    * property #parameters[1][#initializer][@literal.value] was modified

```

### 🧩 Example: convert to JSON

> [!NOTE]
> At the moment, the JSON representation does not include all information from the PHP manual.
> Some elements, such as class methods, are still missing or not completely represented.

The PHP manual is easier for machines to consume in JSON format than XML because JSON offers a simpler, more lightweight, and predictable data structure.
Its key-value format makes it straightforward to process and extract information.
JSON is also natively supported by most modern programming languages, making it easier to integrate with scripts, developer tools, and automated systems.

**Unfortunately, the PHP reference manual is not distributed in JSON format.**

The following example demonstrates how to convert the existing XML manual into JSON:

```php
<?php

use AnioSoftware\EVM as EVM;

require_once __DIR__."/src/evm/index.php";

$result = EVM\load(
	new EVM\EVMOptions,
	new EVM\Loader\XMLv0\Loader(
		manualPath: __DIR__."/example/manual.xml"
	)
);

\fwrite(\STDERR, $result->statistics->toString());

echo \json_encode(
	$result->phpManual, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES
)."\n";
```

Example output:

```
Spent 0ms for enums
Spent 0ms for interfaces
Spent 3ms for classes
Spent 38ms for constants
Spent 109ms for functions
Spent 2ms for function aliases
Spent 273ms for extraction
Spent 9ms for index updates
> Spent 435ms in total <
Loaded 63 namespaces
Loaded 8 enums
Loaded 30 interfaces
Loaded 767 classes
Loaded 4853 constants
Loaded 3403 functions
Loaded 180 function aliases
```

Here's a snippet of how the function [`str_pad`](https://php.net/str_pad) is represented:

```json
{
    "str_pad": {
        "$logicalPropertyDomainPath": "reference/definition/function",
        "@reference.id": "function.str-pad",
        "@definition.metadata": {
            "$logicalPropertyDomainPath": "definitionMetadata",
            "@definitionMetadata.extensionMembership": "core",
            "@definitionMetadata.bookId": "book.strings"
        },
        "@definition.kind": "function",
        "@definition.namespace": "",
        "@definition.name": "str_pad",
        "@definition.fullyQualifiedName": "\\str_pad",
        "@function.parameters": [
            {
                "$logicalPropertyDomainPath": "functionParameter",
                "@functionParameter.name": "string",
                "@functionParameter.type": {
                    "$logicalPropertyDomainPath": "type/builtinType",
                    "@type.kind": "builtin",
                    "@type.namespace": null,
                    "@builtinType.kind": "string"
                },
                "@functionParameter.initializer": null,
                "@functionParameter.flags": 0
            },
            {
                "$logicalPropertyDomainPath": "functionParameter",
                "@functionParameter.name": "length",
                "@functionParameter.type": {
                    "$logicalPropertyDomainPath": "type/builtinType",
                    "@type.kind": "builtin",
                    "@type.namespace": null,
                    "@builtinType.kind": "int"
                },
                "@functionParameter.initializer": null,
                "@functionParameter.flags": 0
            },
            {
                "$logicalPropertyDomainPath": "functionParameter",
                "@functionParameter.name": "pad_string",
                "@functionParameter.type": {
                    "$logicalPropertyDomainPath": "type/builtinType",
                    "@type.kind": "builtin",
                    "@type.namespace": null,
                    "@builtinType.kind": "string"
                },
                "@functionParameter.initializer": {
                    "$logicalPropertyDomainPath": "expression/literal/stringLiteral",
                    "@expression.kind": "literal",
                    "@expression.sourceCode": "\" \"",
                    "@literal.kind": "string",
                    "@literal.value": " ",
                    "@stringLiteral.kind": "doubleQuoted"
                },
                "@functionParameter.flags": 1
            },
            {
                "$logicalPropertyDomainPath": "functionParameter",
                "@functionParameter.name": "pad_type",
                "@functionParameter.type": {
                    "$logicalPropertyDomainPath": "type/builtinType",
                    "@type.kind": "builtin",
                    "@type.namespace": null,
                    "@builtinType.kind": "int"
                },
                "@functionParameter.initializer": {
                    "$logicalPropertyDomainPath": "expression/constantFetch",
                    "@expression.kind": "constantFetch",
                    "@expression.sourceCode": null,
                    "@constantFetch.constant": {
                        "$logicalPropertyDomainPath": "reference/definition",
                        "@reference.id": "constant.str-pad-right",
                        "@definition.metadata": {
                            "$logicalPropertyDomainPath": "definitionMetadata",
                            "@definitionMetadata.extensionMembership": "core",
                            "@definitionMetadata.bookId": "book.strings"
                        },
                        "@definition.kind": "constant",
                        "@definition.namespace": "",
                        "@definition.name": "STR_PAD_RIGHT",
                        "@definition.fullyQualifiedName": "\\STR_PAD_RIGHT"
                    }
                },
                "@functionParameter.flags": 1
            }
        ],
        "@function.flags": 0,
        "@function.returnType": {
            "$logicalPropertyDomainPath": "type/builtinType",
            "@type.kind": "builtin",
            "@type.namespace": null,
            "@builtinType.kind": "string"
        }
    }
}
```

### 🧩 Example: load from JSON

It is also possible to load an already generated JSON manual like this:

```php
<?php

use AnioSoftware\EVM as EVM;

require_once __DIR__."/src/evm/index.php";

$result = EVM\load(
	new EVM\EVMOptions,
	new EVM\Loader\JSONv0\Loader(
		manualPath: __DIR__."/example/manual.json"
	)
);
```

Preliminary testing has shown that loading a JSON manual is approximately 30% faster than loading its XML counterpart.

## API

### Type Hierarchy

```
├──PHPReference
│    └──PHPDefinition
│         ├──PHPFunction
│         ├──PHPFunctionAlias
│         ├──PHPClass
│         ├──PHPInterface
│         ├──PHPEnum
│         └──PHPConstant
├──PHPDefinitionMetadata
├──PHPType
│    ├──PHPTypeCollection
│    │    ├──PHPUnionType
│    │    └──PHPIntersectionType
│    ├──PHPBuiltinType
│    ├──PHPNamedType
│    ├──PHPUnknownType
│    └──PHPUnspecifiedType
├──PHPExpression
│    ├──PHPLiteral
│    │    ├──PHPNullLiteral
│    │    ├──PHPBooleanLiteral
│    │    ├──PHPNumberLiteral
│    │    │    ├──PHPIntegerLiteral
│    │    │    └──PHPFloatLiteral
│    │    └──PHPStringLiteral
│    │         └──PHPDoubleQuotedStringLiteral
│    ├──PHPPlaceholderExpression
│    ├──PHPRawExpression
│    └──PHPConstantFetchExpression
├──PHPFunctionParameter
├──PHPNamespace
├──PHPManualEnums
└──PHPManual
```

## Todo

- Formalize JSON format.
- Formalize PHP api.
