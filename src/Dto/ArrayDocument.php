<?php

declare(strict_types=1);

namespace Xgc\Dto;

readonly class ArrayDocument extends Document
{
    /**
     * @param mixed[] $data
     */
    public function __construct(public array $data = [])
    {
    }

    /**
     * @return mixed[]
     */
    public function json(?ContextInterface $context = null): array
    {
        return $this->data;
    }
}
