<?php

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function csrfField()
{
    return '<input type="hidden" name="token" value="' . e(Session::token()) . '">';
}

function postText($key)
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function validDate($value)
{
    $date = DateTime::createFromFormat('Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value;
}

function taskFormData()
{
    $categories = $_POST['categories'] ?? [];
    if (!is_array($categories)) {
        $categories = [];
    }

    return [
        'title'         => postText('title'),
        'description'   => postText('description'),
        'id_priority'   => postText('id_priority'),
        'id_difficulty' => postText('id_difficulty'),
        'id_status'     => postText('id_status'),
        'due_date'      => postText('due_date'),
        'categories'    => array_values(array_filter($categories, 'is_string')),
    ];
}

function listFilters()
{
    $saved = Session::filters(['search', 'status', 'priority', 'category', 'due', 'sort', 'dir'], 'index');

    return [
        'filters' => [
            'search'   => trim($saved['search'] ?? ''),
            'status'   => $saved['status'] ?? '',
            'priority' => $saved['priority'] ?? '',
            'category' => $saved['category'] ?? '',
            'due'      => $saved['due'] ?? '',
        ],
        'sort' => $saved['sort'] ?? 'id',
        'dir'  => strtolower($saved['dir'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC',
    ];
}
