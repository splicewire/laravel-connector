<?php

namespace Splicewire\Client\Requests\Tags;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * listTags
 *
 * Get a list of filtered tags.
 * Filter according to
 * [eloquent-filters](https://github.com/mehdi-fathi/eloquent-filter#Simple-Examples). Using the name
 * parameter will use a
 * (fuzzystrmatch)[https://www.postgresql.org/docs/current/fuzzystrmatch.html].
 * You may also use
 * ?name:diff=value, which will output a name_diff value using levenshtein comparison, sorted in
 * descending order. ?name:diff=value&name_diff[>]=3 will also filter where the string difference is
 * greather than X.
 */
class ListTags extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/v1/tags';
    }

    public function __construct() {}
}
