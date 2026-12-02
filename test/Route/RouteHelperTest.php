<?php

declare(strict_types=1);

namespace DotTest\Helpers\Route;

use Dot\Helpers\Route\RouteHelper;
use Laminas\Diactoros\Uri;
use Mezzio\Helper\ServerUrlHelper;
use Mezzio\Helper\UrlHelper;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\UriInterface;

class RouteHelperTest extends TestCase
{
    private RouteHelper $routeHelper;

    /**
     * @throws Exception
     */
    protected function setup(): void
    {
        $this->routeHelper = new RouteHelper(
            $this->createStub(UrlHelper::class),
            $this->createStub(ServerUrlHelper::class)
        );
    }

    public function testGenerateUri(): void
    {
        $specs['route_name']   = 'testDotHelpers';
        $specs['route_params'] = ['test'];
        $specs['query_params'] = ['test'];
        $specs['fragment_id']  = 'test';
        $specs['options']      = ['test'];

        $generateUri = $this->routeHelper->generateUri($specs);
        $this->assertContainsOnlyInstancesOf(UriInterface::class, [$generateUri]);
        $generateUri = $this->routeHelper->generateUri($specs, true);
        $this->assertContainsOnlyInstancesOf(UriInterface::class, [$generateUri]);
    }

    /**
     * @throws Exception
     */
    public function testUriEquals(): void
    {
        $uri1 = $this->createStub(UriInterface::class);
        $uri2 = $this->createStub(UriInterface::class);

        $uri1->method('getScheme')->willReturn('test');
        $uri2->method('getScheme')->willReturn('test');

        $uri1->method('getHost')->willReturn('test');
        $uri2->method('getHost')->willReturn('test');

        $uri1->method('getPath')->willReturn('test');
        $uri2->method('getPath')->willReturn('test');

        $uri1->method('getPort')->willReturn(1);
        $uri2->method('getPort')->willReturn(1);

        $generateUri = $this->routeHelper->uriEquals($uri1, $uri2);
        $this->assertTrue($generateUri);
    }

    public function testAppendQueryParam(): void
    {
        $uri    = new Uri();
        $newUri = $this->routeHelper->appendQueryParam($uri, 'test', 'testing');
        $query  = $newUri->getQuery();

        $this->assertContainsOnlyInstancesOf(UriInterface::class, [$newUri]);
        $this->assertEquals('test=testing', $query);
    }

    public function testAppendQueryParamKeepsExistingQuery(): void
    {
        $uri    = (new Uri())->withQuery('first=one&second=two');
        $newUri = $this->routeHelper->appendQueryParam($uri, 'third', 'three');

        $this->assertSame('first=one&second=two&third=three', $newUri->getQuery());
    }

    public function testAppendQueryParamOverwritesExistingParam(): void
    {
        $uri    = (new Uri())->withQuery('test=old');
        $newUri = $this->routeHelper->appendQueryParam($uri, 'test', 'new');

        $this->assertSame('test=new', $newUri->getQuery());
    }

    /**
     * @throws Exception
     */
    public function testGetAndSetUrlHelper(): void
    {
        $urlHelper = $this->createStub(UrlHelper::class);
        $this->routeHelper->setUrlHelper($urlHelper);

        $this->assertSame($urlHelper, $this->routeHelper->getUrlHelper());
    }

    /**
     * @throws Exception
     */
    public function testGetAndSetServerUrlHelper(): void
    {
        $serverUrlHelper = $this->createStub(ServerUrlHelper::class);
        $this->routeHelper->setServerUrlHelper($serverUrlHelper);

        $this->assertSame($serverUrlHelper, $this->routeHelper->getServerUrlHelper());
    }
}
