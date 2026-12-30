<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class RegisterDto
{
    public function __construct(
        #[Assert\NotBlank(normalizer: 'trim', message: 'Username is required.')] #[Assert\Length(
            min: 2,
            max: 180,
            minMessage: 'Username must be at least two characters long.',
            maxMessage: 'The username can be a maximum of 180 characters long.',
        )]
        public ?string $username,
        #[Assert\NotBlank(normalizer: 'trim', message: 'Password is required.')] #[Assert\Length(
            min: 8,
            max: 255,
            minMessage: 'Password must be at least eight characters long.',
            maxMessage: 'The password can be a maximum of 255 characters long.',
        )]
        public ?string $password,
        #[Assert\NotBlank(normalizer: 'trim', message: 'Password must be confirmed.')]
        #[Assert\EqualTo(propertyPath: 'password', message: 'Passwords must match.')]
        public ?string $confirmPassword,
    ) {}
}
