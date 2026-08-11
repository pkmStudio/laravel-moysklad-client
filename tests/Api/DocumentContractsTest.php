<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs\CommissionReportInDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs\CommissionReportInReturnedPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs\CommissionReportInReturnedPositionListDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\DTOs\CommissionReportOutDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\DTOs\CommissionReportOutPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\DTOs\CommissionReportOutPositionListDto;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs\ProcessingOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs\ProcessingOrderPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs\ProcessingOrderPositionListDto;

it('keeps document file methods typed as Remap file collections and file lists', function () {
    foreach (documentApiClasses() as $apiClass) {
        $reflection = new ReflectionClass($apiClass);

        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if (preg_match('/^add[A-Za-z]+Files$/', $method->getName()) === 1) {
                expect(namedType($method->getParameters()[1] ?? null))->toBe(MoySkladDtoCollection::class);
                expect(namedType($method->getReturnType()))->toBe(MoySkladDtoCollection::class);
            }

            if (preg_match('/^get[A-Za-z]+Files$/', $method->getName()) === 1) {
                expect(namedType($method->getReturnType()))->toBe(FileListDto::class);
            }
        }
    }
});

it('keeps plural document positions methods typed as list DTOs', function () {
    foreach (documentApiClasses() as $apiClass) {
        $reflection = new ReflectionClass($apiClass);

        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if (preg_match('/^get[A-Za-z]+Positions$/', $method->getName()) !== 1) {
                continue;
            }

            $returnType = namedType($method->getReturnType());

            expect($returnType)->not->toBeNull();
            expect($returnType)->toEndWith('PositionListDto');
        }
    }
});

it('hydrates corrected document position list fields', function () {
    $commissionReportOut = CommissionReportOutDto::fromArray([
        'positions' => ['rows' => [['id' => 'position-1']]],
    ]);
    $processingOrder = ProcessingOrderDto::fromArray([
        'positions' => ['rows' => [['id' => 'position-2']]],
    ]);
    $commissionReportInReturnedPositions = CommissionReportInReturnedPositionListDto::fromArray([
        'rows' => [['id' => 'position-3']],
    ]);

    expect($commissionReportOut->positions)->toBeInstanceOf(CommissionReportOutPositionListDto::class);
    expect($commissionReportOut->positions->rows->all()[0])->toBeInstanceOf(CommissionReportOutPositionDto::class);
    expect($processingOrder->positions)->toBeInstanceOf(ProcessingOrderPositionListDto::class);
    expect($processingOrder->positions->rows->all()[0])->toBeInstanceOf(ProcessingOrderPositionDto::class);
    expect($commissionReportInReturnedPositions->rows->all()[0])->toBeInstanceOf(CommissionReportInReturnedPositionDto::class);
});

/**
 * @return array<int, class-string>
 */
function documentApiClasses(): array
{
    $classes = [];

    foreach (glob(__DIR__.'/../../src/Api/Documents/*/*Api.php') ?: [] as $file) {
        $group = basename(dirname($file));
        $class = "PkmStudio\\MoySkladClient\\Api\\Documents\\{$group}\\{$group}Api";

        if (class_exists($class)) {
            $classes[] = $class;
        }
    }

    sort($classes);

    return $classes;
}

function namedType(ReflectionParameter|ReflectionType|null $subject): ?string
{
    if ($subject instanceof ReflectionParameter) {
        $subject = $subject->getType();
    }

    return $subject instanceof ReflectionNamedType ? $subject->getName() : null;
}
