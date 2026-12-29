<?php
*NAME:KELVIN TWENEBOAH KODUA AYIMADU
*STUDENT ID:22489833
*Question 2:inheritance
declare(strict_types=1);

class Product
{
        public function __construct(
                    protected string $name,
                            protected float $price,
                                    private string $sku
        ) {
        }

            final public function getSku(): string
                {
                            return $this->sku;
                }

                    public function getPrice(): float
                        {
                                    return $this->price;
                        }

                            public function applyDiscount(float $percent): void
                                {
                                            if ($percent < 0 || $percent > 100) {
                                                            throw new InvalidArgumentException("Discount percent must be between 0 and 100.");
                                            }

                                                    $this->price -= $this->price * ($percent / 100);
                                }

                                    public function getSummary(): string
                                        {
                                                    $formattedPrice = number_format($this->price, 2);
                                                            return "{$this->name} ({$this->sku}) - GHS {$formattedPrice}";
                                        }
}

                                            }
        }
        )
}
