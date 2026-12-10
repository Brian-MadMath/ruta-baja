<?php

/*
| S1-T01 email normalization rule (D54): trim surrounding whitespace, lowercase the
| whole address with Unicode case mapping, nothing else.
*/

use App\Support\Identity\EmailNormalizer;

it('normalizes an email address', function (string $input, string $expected): void {
    expect(EmailNormalizer::normalize($input))->toBe($expected);
})->with([
    'already normalized' => ['ana@example.com', 'ana@example.com'],
    'mixed case local part and domain' => ['Ana.Ruiz@Example.COM', 'ana.ruiz@example.com'],
    'surrounding ASCII whitespace' => [" \t ana@example.com \r\n", 'ana@example.com'],
    'surrounding Unicode whitespace' => ["\u{00A0}\u{2003}ana@example.com\u{3000}", 'ana@example.com'],
    'non-ASCII letters' => ['ÉMILE@EXEMPLE.FR', 'émile@exemple.fr'],
    'dots and plus tags are not folded' => ['A.N.A+trips@GMAIL.com', 'a.n.a+trips@gmail.com'],
    'inner whitespace is kept' => ['ana ruiz@example.com', 'ana ruiz@example.com'],
]);

it('is idempotent', function (): void {
    $once = EmailNormalizer::normalize('  ÉMILE.Ruiz+X@Exemple.FR ');

    expect(EmailNormalizer::normalize($once))->toBe($once);
});
