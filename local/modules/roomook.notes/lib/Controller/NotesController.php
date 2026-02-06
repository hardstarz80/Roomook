<?php

namespace Roomook\Notes\Controller;

use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Engine\Response\AjaxJson;
use Bitrix\Main\Error;
use Bitrix\Main\Type\DateTime;
use Roomook\Notes\Entity\NoteTable;
use Roomook\Notes\Service\NoteValidator;

class NotesController extends Controller
{
    public function listAction()
    {
        return NoteTable::getList([
            'select' => ['ID', 'TITLE', 'CONTENT', 'CREATED_AT', 'UPDATED_AT'],
            'order' => ['ID' => 'DESC'],
        ])->fetchAll();
    }

    public function getAction(int $id)
    {
        $row = NoteTable::getByPrimary($id, [
            'select' => ['ID', 'TITLE', 'CONTENT', 'CREATED_AT', 'UPDATED_AT'],
        ])->fetch();

        if (!$row) {
            return AjaxJson::createError([new Error('Not found', 'NOT_FOUND')]);
        }

        return $row;
    }

    public function createAction(array $fields)
    {
        [$title, $content, $errors] = NoteValidator::validate($fields);

        if ($errors) {
            return AjaxJson::createError([new Error('Validation failed', 'VALIDATION', $errors)]);
        }

        $now = new DateTime();

        $result = NoteTable::add([
            'TITLE' => $title,
            'CONTENT' => $content,
            'CREATED_AT' => $now,
            'UPDATED_AT' => $now,
        ]);

        if (!$result->isSuccess()) {
            return AjaxJson::createError($result->getErrorCollection());
        }

        return NoteTable::getByPrimary($result->getId(), [
            'select' => ['ID', 'TITLE', 'CONTENT', 'CREATED_AT', 'UPDATED_AT'],
        ])->fetch();
    }

    public function updateAction(int $id, array $fields)
    {
        $exists = NoteTable::getByPrimary($id)->fetch();
        if (!$exists) {
            return AjaxJson::createError([new Error('Not found', 'NOT_FOUND')]);
        }

        [$title, $content, $errors] = NoteValidator::validate($fields);
        if ($errors) {
            return AjaxJson::createError([new Error('Validation failed', 'VALIDATION', $errors)]);
        }

        $result = NoteTable::update($id, [
            'TITLE' => $title,
            'CONTENT' => $content,
            'UPDATED_AT' => new DateTime(),
        ]);

        if (!$result->isSuccess()) {
            return AjaxJson::createError($result->getErrorCollection());
        }

        return NoteTable::getByPrimary($id, [
            'select' => ['ID', 'TITLE', 'CONTENT', 'CREATED_AT', 'UPDATED_AT'],
        ])->fetch();
    }

    public function deleteAction(int $id)
    {
        $exists = NoteTable::getByPrimary($id)->fetch();
        if (!$exists) {
            return AjaxJson::createError([new Error('Not found', 'NOT_FOUND')]);
        }

        $result = NoteTable::delete($id);
        if (!$result->isSuccess()) {
            return AjaxJson::createError($result->getErrorCollection());
        }

        return ['status' => 'deleted'];
    }
}
