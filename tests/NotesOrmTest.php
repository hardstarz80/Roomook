<?php
declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use Bitrix\Main\Type\DateTime;
use Roomook\Notes\Entity\NoteTable;
use Roomook\Notes\Service\NoteValidator;

final class NotesOrmTest extends TestCase
{
    public function testValidatorRejectsEmpty(): void
    {
        [, , $errors] = NoteValidator::validate(['title' => '', 'content' => '']);
        $this->assertArrayHasKey('title', $errors);
        $this->assertArrayHasKey('content', $errors);
    }

    public function testCrudViaOrm(): void
    {
        $now = new DateTime();

        $add = NoteTable::add([
            'TITLE' => 'Test',
            'CONTENT' => 'Hello',
            'CREATED_AT' => $now,
            'UPDATED_AT' => $now,
        ]);

        $this->assertTrue($add->isSuccess(), implode('; ', $add->getErrorMessages()));
        $id = (int)$add->getId();
        $this->assertGreaterThan(0, $id);

        $row = NoteTable::getByPrimary($id)->fetch();
        $this->assertIsArray($row);
        $this->assertSame('Test', $row['TITLE']);
        $this->assertSame('Hello', $row['CONTENT']);

        $upd = NoteTable::update($id, [
            'TITLE' => 'Test2',
            'CONTENT' => 'Hello2',
            'UPDATED_AT' => new DateTime(),
        ]);
        $this->assertTrue($upd->isSuccess(), implode('; ', $upd->getErrorMessages()));

        $row2 = NoteTable::getByPrimary($id)->fetch();
        $this->assertSame('Test2', $row2['TITLE']);
        $this->assertSame('Hello2', $row2['CONTENT']);

        $list = NoteTable::getList([
            'select' => ['ID','TITLE'],
            'filter' => ['=ID' => $id],
        ])->fetchAll();
        $this->assertCount(1, $list);

        $del = NoteTable::delete($id);
        $this->assertTrue($del->isSuccess(), implode('; ', $del->getErrorMessages()));

        $row3 = NoteTable::getByPrimary($id)->fetch();
        $this->assertFalse((bool)$row3);
    }
}
