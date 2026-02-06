<?php

namespace Roomook\Notes\Entity;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\StringField;

class NoteTable extends DataManager
{
    public static function getTableName()
    {
        return 'roomook_note';
    }

    public static function getMap()
    {
        return [
            (new IntegerField('ID'))
                ->configurePrimary(true)
                ->configureAutocomplete(true),

            (new StringField('TITLE'))
                ->configureRequired(true)
                ->configureSize(255),

            (new TextField('CONTENT'))
                ->configureRequired(true),

            (new DatetimeField('CREATED_AT'))
                ->configureRequired(true),

            (new DatetimeField('UPDATED_AT'))
                ->configureRequired(true),
        ];
    }
}
