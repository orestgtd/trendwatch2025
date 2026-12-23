<?php

namespace Tests\Support;

/**
 * @method $this assertDatabaseHas(string $table, array $data = [], ?string $connection = null)
 * @method $this assertDatabaseMissing(string $table, array $data = [], ?string $connection = null)
 */
trait DatabaseHasGivenWhenThen
{
    /** ---------------- THEN ---------------- */

    protected function thenTheDatabaseContainsTrades(array $expectedTrades): void
    {
        foreach ($expectedTrades as $trade) {
            $this->assertDatabaseHas('trades', $trade);
        }
    }

    protected function thenTheDatabaseDoesNotContainTrades(array $unexpectedTrades): void
    {
        foreach ($unexpectedTrades as $trade) {
            $this->assertDatabaseMissing('trades', $trade);
        }
    }

    protected function thenTheDatabaseContainsSecurities(array $expectedSecurities): void
    {
        foreach ($expectedSecurities as $security) {
            $this->assertDatabaseHas('securities', $security);
        }
    }

    protected function thenTheDatabaseContainsPositions(array $expectedPositions): void
    {
        foreach ($expectedPositions as $position) {
            $this->assertDatabaseHas('positions', $position);
        }
    }

    protected function thenTheDatabaseContainsRealizedGains(array $expectedRealizedGainBases): void
    {
        foreach ($expectedRealizedGainBases as $realizedGainBasis) {
            $this->assertDatabaseHas('realized_gain_basis', $realizedGainBasis);
        }
    }

    protected function thenTheDatabaseDoesNotContainRealizedGains(array $unexpectedRealizedGainBases): void
    {
        foreach ($unexpectedRealizedGainBases as $realizedGainBasis) {
            $this->assertDatabaseMissing('realized_gain_basis', $realizedGainBasis);
        }
    }

    protected function thenTheDatabaseContainsEvents(array $expectedEvents): void
    {
        foreach ($expectedEvents as $expected) {
            $this->assertDatabaseHas('eventstore', $expected);
        }
    }
}
