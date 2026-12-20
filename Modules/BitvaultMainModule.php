<?php declare(strict_types = 1);

/*  Idea (c) 2023 Nikita Zhavoronkov, nikzh@nikzh.com
 *  Copyright (c) 2023-2024 3xpl developers, 3@3xpl.com, see CONTRIBUTORS.md
 *  Distributed under the MIT software license, see LICENSE.md  */

/*  This is the main BitVault module. It requires BitVault Core (https://github.com/bitvault-developers/bitvault-node)
 *  with `txindex` set to true to run.  */

final class BitvaultMainModule extends UTXOMainModule implements Module, TransactionSpecials, SupplySpecial, BroadcastTransactionSpecial
{
    function initialize()
    {
        // CoreModule
        $this->blockchain = 'bitvault';
        $this->module = 'bitvault-main';
        $this->is_main = true;
        $this->currency = 'bitvault'; // Static
        $this->currency_details = ['name' => 'BitVault', 'symbol' => 'BVT', 'decimals' => 8, 'description' => null];
        $this->first_block_date = '2026-04-26';

        // UTXOMainModule
        $this->p2pk_prefix1 = '';
        $this->p2pk_prefix2 = '32';
    }
}
