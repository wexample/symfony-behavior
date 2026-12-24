<?php

namespace Wexample\SymfonyBehavior\Form\DataTransformer;

use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

/**
 * A tree as a field holds it — its JSON, a text — and as it is kept: decoded,
 * its objects as arrays. An empty field is no tree.
 *
 * @implements DataTransformerInterface<array<string, mixed>|null, string>
 */
final class BehaviorTreeTransformer implements DataTransformerInterface
{
    public function transform(mixed $value): string
    {
        return null === $value ? '' : json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    public function reverseTransform(mixed $value): ?array
    {
        if (null === $value || '' === trim((string) $value)) {
            return null;
        }

        try {
            $tree = json_decode((string) $value, true, flags: JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new TransformationFailedException('A tree is written in JSON.', previous: $exception);
        }

        if (! is_array($tree)) {
            throw new TransformationFailedException('A tree is an object holding its root.');
        }

        return $tree;
    }
}
