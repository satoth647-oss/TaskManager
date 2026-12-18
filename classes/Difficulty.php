<?php

class Difficulty extends Lookup
{
    protected $table       = 'difficulty';
    protected $idColumn    = 'id_difficulty';
    protected $labelColumn = 'difficulty';
    protected $orderBy     = 'id_difficulty';
}
