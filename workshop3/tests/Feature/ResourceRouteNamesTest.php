<?php

namespace Tests\Feature;

use Tests\TestCase;

class ResourceRouteNamesTest extends TestCase
{
    public function test_web_and_api_resource_routes_generate_distinct_urls(): void
    {
        $routes = [
            'courses.index' => ['/courses', []],
            'courses.create' => ['/courses/create', []],
            'courses.store' => ['/courses', []],
            'courses.show' => ['/courses/42', [42]],
            'courses.edit' => ['/courses/42/edit', [42]],
            'courses.update' => ['/courses/42', [42]],
            'courses.destroy' => ['/courses/42', [42]],
            'students.index' => ['/students', []],
            'students.create' => ['/students/create', []],
            'students.store' => ['/students', []],
            'students.show' => ['/students/42', [42]],
            'students.edit' => ['/students/42/edit', [42]],
            'students.update' => ['/students/42', [42]],
            'students.destroy' => ['/students/42', [42]],
            'api.courses.index' => ['/api/courses', []],
            'api.courses.store' => ['/api/courses', []],
            'api.courses.show' => ['/api/courses/42', [42]],
            'api.courses.update' => ['/api/courses/42', [42]],
            'api.courses.destroy' => ['/api/courses/42', [42]],
            'api.students.index' => ['/api/students', []],
            'api.students.store' => ['/api/students', []],
            'api.students.show' => ['/api/students/42', [42]],
            'api.students.update' => ['/api/students/42', [42]],
            'api.students.destroy' => ['/api/students/42', [42]],
        ];

        foreach ($routes as $name => [$expectedPath, $parameters]) {
            $this->assertSame(
                $expectedPath,
                parse_url(route($name, $parameters), PHP_URL_PATH),
                "Route [{$name}] should generate [{$expectedPath}].",
            );
        }
    }
}
