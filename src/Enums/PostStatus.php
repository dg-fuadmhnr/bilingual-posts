<?php

namespace DgFuadmhnr\BilingualPosts\Enums;

use Filament\Support\Contracts\HasLabel;

enum PostStatus: string implements HasLabel
{
    case Draft = 'draft';
    case Published = 'published';

    public function getLabel(): string
    {
        return match ($this) {
            self::Draft => __('bilingual-posts::post.status.draft'),
            self::Published => __('bilingual-posts::post.status.published'),
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::Draft->value => self::Draft->getLabel(),
            self::Published->value => self::Published->getLabel(),
        ];
    }
}
