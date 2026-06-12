<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use Config\App;

final class EnvironmentConfigTest extends CIUnitTestCase
{
    public function testBaseUrlUsesEnvironmentValue(): void
    {
        putenv('app.baseURL=http://ci4.test/');

        $config = new App();

        $this->assertSame('http://ci4.test/', $config->baseURL);

        putenv('app.baseURL');
    }
}
