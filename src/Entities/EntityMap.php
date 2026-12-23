<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities;

use Pdik\ExactOnline\Exceptions\ConfigurationException;

/**
 * Swaps generated entity classes for subclasses of your own.
 */
final class EntityMap
{
    /** @var array<class-string<Entity>, class-string<Entity>> */
    private array $overrides = [];

    /**
     * @param  class-string<Entity>  $entity
     * @param  class-string<Entity>  $replacement
     */
    public function use(string $entity, string $replacement): void
    {
        $this->overrides[$entity] = $replacement;
    }

    /**
     * @param  class-string<Entity>  $entity
     * @return class-string<Entity>
     */
    public function resolve(string $entity): string
    {
        $class = $this->overrides[$entity] ?? config('exact-online.entities', [])[$entity] ?? $entity;

        return is_a($class, $entity, true) ? $class : throw new ConfigurationException("[{$class}] must extend [{$entity}].");
    }
}
