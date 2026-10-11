<?php

declare(strict_types=1);

namespace Xgc\Dto;

readonly class ArrayDocument extends Document
{
    public function __construct(public mixed $data = [])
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
