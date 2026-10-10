<?php

namespace Tests\Unit;

use App\Models\Autor;
use PHPUnit\Framework\TestCase;

class AutorTest extends TestCase
{
    public function test_it_uses_the_autores_table(): void
    {
        $this->assertSame('autores', (new Autor())->getTable());
    }
}
