<?php

declare(strict_types=1);

use Softgeng\UploadPost\Data\AnalyticsQueryData;
use Softgeng\UploadPost\Data\CommentActionData;
use Softgeng\UploadPost\Data\CommentQueryData;
use Softgeng\UploadPost\Data\CommonUploadData;
use Softgeng\UploadPost\Data\CreateCommentData;
use Softgeng\UploadPost\Data\DeleteCommentData;
use Softgeng\UploadPost\Data\EditPostData;
use Softgeng\UploadPost\Data\GenerateJwtData;
use Softgeng\UploadPost\Data\ResponseData;
use Softgeng\UploadPost\Data\UploadDocumentData;
use Softgeng\UploadPost\Data\UploadPhotosData;
use Softgeng\UploadPost\Data\UploadTextData;
use Softgeng\UploadPost\Data\UploadVideoData;
use Softgeng\UploadPost\Data\YouTubeSubtitleData;
use Softgeng\UploadPost\Support\MultipartPayload;

/**
 * What a request class sends: its array or query form and the names of its multipart parts.
 *
 * @return list<mixed>
 */
function sentForm(object $data): array
{
    $sent = [];
    foreach (['toArray', 'toQuery'] as $method) {
        if (method_exists($data, $method)) {
            $sent[] = $data->{$method}();
        }
    }
    if (method_exists($data, 'toMultipart')) {
        $sent[] = array_column($data->toMultipart()->all(), 'name');
    } elseif (method_exists($data, 'addTo')) {
        $data->addTo($payload = new MultipartPayload);
        $sent[] = array_column($payload->all(), 'name');
    }

    return $sent;
}

// The least input each request class with required fields needs.
const REQUIRED_INPUT = [
    AnalyticsQueryData::class => ['platforms' => ['instagram']],
    CommentActionData::class => ['platform' => 'x', 'user' => 'p', 'action' => 'hide'],
    CommentQueryData::class => ['platform' => 'x', 'user' => 'p'],
    CommonUploadData::class => ['user' => 'p', 'platform' => ['x']],
    CreateCommentData::class => ['platform' => 'x', 'user' => 'p'],
    DeleteCommentData::class => ['platform' => 'x', 'user' => 'p', 'comment_id' => '1'],
    EditPostData::class => ['platform' => 'youtube', 'user' => 'p', 'post_id' => '1'],
    GenerateJwtData::class => ['username' => 'p'],
    UploadDocumentData::class => ['document' => __FILE__, 'user' => 'p', 'title' => 'T', 'platform' => ['linkedin']],
    UploadPhotosData::class => ['photos' => [__FILE__], 'common' => ['user' => 'p', 'platform' => ['x']]],
    UploadTextData::class => ['common' => ['user' => 'p', 'platform' => ['x']]],
    UploadVideoData::class => ['video' => __FILE__, 'common' => ['user' => 'p', 'platform' => ['x']]],
];

// Every request class in src/Data, found on disk so a new one is tested without being listed here.
// YouTubeSubtitleData is left out on purpose: the API reads an empty youtube_subtitle_name as the default track.
dataset('request classes', function (): array {
    $classes = [];
    foreach ([...glob(__DIR__.'/../../src/Data/*.php'), ...glob(__DIR__.'/../../src/Data/Platforms/*.php')] as $file) {
        $class = 'Softgeng\\UploadPost\\Data\\'.(str_contains($file, '/Platforms/') ? 'Platforms\\' : '').basename($file, '.php');
        $reflection = new ReflectionClass($class);
        if ($reflection->isAbstract() || $reflection->isSubclassOf(ResponseData::class) || ! $reflection->hasMethod('fromArray') || $class === YouTubeSubtitleData::class) {
            continue;
        }
        $hasRequired = array_filter($reflection->getConstructor()?->getParameters() ?? [], static fn (ReflectionParameter $param): bool => ! $param->isDefaultValueAvailable());
        if ($hasRequired && ! isset(REQUIRED_INPUT[$class])) {
            throw new LogicException("Add the required input of {$class} to REQUIRED_INPUT.");
        }
        $classes[$reflection->getShortName()] = [$class, REQUIRED_INPUT[$class] ?? []];
    }

    return $classes;
});

test('a blank optional field is sent exactly as if it were left out', function (string $class, array $base): void {
    $unset = $class::fromArray($base);
    $required = [];
    foreach ((new ReflectionClass($class))->getConstructor()?->getParameters() ?? [] as $param) {
        if (! $param->isDefaultValueAvailable()) {
            $required[$param->getName()] = $unset->{$param->getName()};
        }
    }
    $direct = new $class(...$required);

    foreach ((new ReflectionClass($class))->getConstructor()?->getParameters() ?? [] as $param) {
        $field = $param->getName();
        if (! $param->isDefaultValueAvailable() || $field === 'common') {
            continue;
        }
        $acceptsString = in_array('string', array_map(
            static fn (ReflectionNamedType $type): string => $type->getName(),
            $param->getType() instanceof ReflectionUnionType ? $param->getType()->getTypes() : [$param->getType()],
        ), true);

        foreach (['', ' '] as $blank) {
            expect(sentForm($class::fromArray([...$base, $field => $blank])))
                ->toEqual(sentForm($unset), "{$class}::fromArray() with blank {$field}");
            if ($acceptsString) {
                expect(sentForm(new $class(...[...$required, $field => $blank])))
                    ->toEqual(sentForm($direct), "new {$class}() with blank {$field}");
            }
        }
    }
})->with('request classes');
