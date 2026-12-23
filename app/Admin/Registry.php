<?php

namespace App\Admin;

class Registry
{
    /** @return array<string, Resource> */
    public static function all(): array
    {
        static $all;

        return $all ??= collect([
            new PageResource('page'),
            new PageResource('service'),
            new PageResource('solution'),
            new PageResource('product'),
            new PostResource,
            new CategoryResource,
            new DocumentResource,
            new ClientResource,
            new AssistantTopicResource,
            new AssistantQuestionResource,
            new VacancyResource,
            new TranslationResource,
            new MenuResource,
            new RedirectResource,
            new UserResource,
        ])->keyBy('key')->all();
    }

    public static function get(string $key): Resource
    {
        return self::all()[$key] ?? abort(404);
    }
}
