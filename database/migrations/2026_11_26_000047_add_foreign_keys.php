<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Llaves foráneas de las tablas base (generada desde la base existente).
 */
class AddForeignKeys extends Migration
{
    public function up()
    {
        Schema::table('account_receivable_payments', function (Blueprint $table) {
            $table->foreign('account_receivable_id', 'fk_arp_account')->references('id')->on('account_receivables')->onDelete('CASCADE')->onUpdate('NO ACTION');
            $table->foreign('payment_id', 'fk_arp_payment')->references('id')->on('payments')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->foreign('received_by', 'fk_arp_user')->references('id')->on('users')->onDelete('NO ACTION')->onUpdate('NO ACTION');
        });

        Schema::table('account_receivables', function (Blueprint $table) {
            $table->foreign('customer_id', 'fk_ar_customer')->references('id')->on('customers')->onDelete('CASCADE')->onUpdate('NO ACTION');
            $table->foreign('sale_id', 'fk_ar_sale')->references('id')->on('sales')->onDelete('CASCADE')->onUpdate('NO ACTION');
            $table->foreign('seller_id', 'fk_ar_seller')->references('id')->on('users')->onDelete('NO ACTION')->onUpdate('NO ACTION');
        });

        Schema::table('customer_credit_settings', function (Blueprint $table) {
            $table->foreign('customer_id', 'fk_customer_credit_customer')->references('id')->on('customers')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('customer_product_prices', function (Blueprint $table) {
            $table->foreign('customer_id', 'fk_customer_product_prices_customer')->references('id')->on('customers')->onDelete('CASCADE')->onUpdate('NO ACTION');
            $table->foreign('product_id', 'fk_customer_product_prices_product')->references('id')->on('products')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->foreign('user_id', 'customers_user_id_foreign')->references('id')->on('users')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('dashboard_links', function (Blueprint $table) {
            $table->foreign('permission_id', 'dashboard_links_permission_id_foreign')->references('id')->on('permissions')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->foreign('submenu_id', 'dashboard_links_submenu_id_foreign')->references('id')->on('dashboard_submenus')->onDelete('NO ACTION')->onUpdate('NO ACTION');
        });

        Schema::table('dashboard_submenus', function (Blueprint $table) {
            $table->foreign('section_id', 'dashboard_submenus_section_id_foreign')->references('id')->on('dashboard_sections')->onDelete('NO ACTION')->onUpdate('NO ACTION');
        });

        Schema::table('inventories', function (Blueprint $table) {
            $table->foreign('product_id', 'fk_inventories_product')->references('id')->on('products')->onDelete('SET NULL')->onUpdate('NO ACTION');
            $table->foreign('user_id', 'inventories_user_id_foreign')->references('id')->on('users')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('inventory_movements', function (Blueprint $table) {
            $table->foreign('product_id', 'fk_inventory_movements_product')->references('id')->on('products')->onDelete('CASCADE')->onUpdate('NO ACTION');
            $table->foreign('inventory_id', 'inventory_movements_inventory_id_foreign')->references('id')->on('inventories')->onDelete('CASCADE')->onUpdate('NO ACTION');
            $table->foreign('sale_id', 'inventory_movements_sale_id_foreign')->references('id')->on('sales')->onDelete('SET NULL')->onUpdate('NO ACTION');
        });

        Schema::table('payment_sale', function (Blueprint $table) {
            $table->foreign('payment_id', 'payment_sale_payment_id_foreign')->references('id')->on('payments')->onDelete('CASCADE')->onUpdate('NO ACTION');
            $table->foreign('sale_id', 'payment_sale_sale_id_foreign')->references('id')->on('sales')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('permission_role', function (Blueprint $table) {
            $table->foreign('permission_id', 'permission_role_permission_id_foreign')->references('id')->on('permissions')->onDelete('CASCADE')->onUpdate('NO ACTION');
            $table->foreign('role_id', 'permission_role_role_id_foreign')->references('id')->on('roles')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('product_lots', function (Blueprint $table) {
            $table->foreign('product_id', 'fk_product_lots_product')->references('id')->on('products')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->foreign('production_order_id', 'fk_product_lots_production_order')->references('id')->on('production_orders')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->foreign('warehouse_id', 'fk_product_lots_warehouse')->references('id')->on('warehouses')->onDelete('NO ACTION')->onUpdate('NO ACTION');
        });

        Schema::table('product_recipe_items', function (Blueprint $table) {
            $table->foreign('raw_material_id', 'fk_recipe_item_material')->references('id')->on('raw_materials')->onDelete('CASCADE')->onUpdate('NO ACTION');
            $table->foreign('product_recipe_id', 'fk_recipe_item_recipe')->references('id')->on('product_recipes')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('product_recipes', function (Blueprint $table) {
            $table->foreign('manufactured_product_id', 'fk_recipes_manufactured')->references('id')->on('manufactured_products')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('production_order_items', function (Blueprint $table) {
            $table->foreign('production_order_id', 'production_order_items_ibfk_1')->references('id')->on('production_orders')->onDelete('CASCADE')->onUpdate('NO ACTION');
            $table->foreign('raw_material_id', 'production_order_items_ibfk_2')->references('id')->on('raw_materials')->onDelete('NO ACTION')->onUpdate('NO ACTION');
        });

        Schema::table('production_order_products', function (Blueprint $table) {
            $table->foreign('production_order_id', 'fk_pop_order')->references('id')->on('production_orders')->onDelete('CASCADE')->onUpdate('NO ACTION');
            $table->foreign('product_recipe_id', 'fk_pop_recipe')->references('id')->on('product_recipes')->onDelete('SET NULL')->onUpdate('NO ACTION');
            $table->foreign('manufactured_product_id', 'fk_production_manufactured')->references('id')->on('manufactured_products')->onDelete('NO ACTION')->onUpdate('NO ACTION');
        });

        Schema::table('production_order_yields', function (Blueprint $table) {
            $table->foreign('production_order_id', 'fk_production_order_yields_order')->references('id')->on('production_orders')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreign('cut_id', 'fk_products_cut')->references('id')->on('cuts')->onDelete('SET NULL')->onUpdate('NO ACTION');
            $table->foreign('manufactured_product_id', 'fk_products_manufactured')->references('id')->on('manufactured_products')->onDelete('SET NULL')->onUpdate('NO ACTION');
            $table->foreign('type_id', 'products_type_id_foreign')->references('id')->on('types')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('purchase_boning', function (Blueprint $table) {
            $table->foreign('purchase_id', 'fk_purchase_boning_purchase')->references('id')->on('purchases')->onDelete('CASCADE')->onUpdate('CASCADE');
        });

        Schema::table('purchase_items', function (Blueprint $table) {
            $table->foreign('raw_material_id', 'fk_purchase_items_material')->references('id')->on('raw_materials')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->foreign('purchase_id', 'fk_purchase_items_purchase')->references('id')->on('purchases')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->foreign('supplier_id', 'fk_purchase_supplier')->references('id')->on('suppliers')->onDelete('NO ACTION')->onUpdate('NO ACTION');
        });

        Schema::table('raw_material_lots', function (Blueprint $table) {
            $table->foreign('raw_material_id', 'fk_rml_material')->references('id')->on('raw_materials')->onDelete('CASCADE')->onUpdate('NO ACTION');
            $table->foreign('purchase_id', 'fk_rml_purchase')->references('id')->on('purchases')->onDelete('SET NULL')->onUpdate('NO ACTION');
            $table->foreign('supplier_id', 'fk_rml_supplier')->references('id')->on('suppliers')->onDelete('SET NULL')->onUpdate('NO ACTION');
            $table->foreign('warehouse_id', 'fk_rml_warehouse')->references('id')->on('warehouses')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('raw_material_movements', function (Blueprint $table) {
            $table->foreign('raw_material_lot_id', 'fk_rmm_lot')->references('id')->on('raw_material_lots')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->foreign('raw_material_id', 'fk_rmm_raw_material')->references('id')->on('raw_materials')->onDelete('NO ACTION')->onUpdate('NO ACTION');
        });

        Schema::table('sale_product_lots', function (Blueprint $table) {
            $table->foreign('product_lot_id', 'fk_sale_product_lots_product_lot')->references('id')->on('product_lots')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->foreign('sale_product_id', 'fk_sale_product_lots_sale_product')->references('id')->on('sale_products')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('sale_products', function (Blueprint $table) {
            $table->foreign('product_id', 'fk_sale_products')->references('id')->on('products')->onDelete('NO ACTION')->onUpdate('NO ACTION');
            $table->foreign('sale_id', 'sale_products_sale_id_foreign')->references('id')->on('sales')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->foreign('user_id', 'sales_user_id_foreign')->references('id')->on('users')->onDelete('NO ACTION')->onUpdate('NO ACTION');
        });

        Schema::table('seller_inventory_assignment_lots', function (Blueprint $table) {
            $table->foreign('assignment_id', 'fk_assignment_lots_assignment')->references('id')->on('seller_inventory_assignments')->onDelete('CASCADE')->onUpdate('CASCADE');
            $table->foreign('product_lot_id', 'fk_assignment_lots_product_lot')->references('id')->on('product_lots')->onDelete('NO ACTION')->onUpdate('CASCADE');
        });

        Schema::table('seller_inventory_assignments', function (Blueprint $table) {
            $table->foreign('seller_id', 'fk_seller_inventory_assignments_seller')->references('id')->on('users')->onDelete('NO ACTION')->onUpdate('CASCADE');
        });

        Schema::table('seller_inventory_movements', function (Blueprint $table) {
            $table->foreign('assignment_id', 'fk_seller_movements_assignment')->references('id')->on('seller_inventory_assignments')->onDelete('CASCADE')->onUpdate('CASCADE');
            $table->foreign('product_lot_id', 'fk_seller_movements_product_lot')->references('id')->on('product_lots')->onDelete('NO ACTION')->onUpdate('CASCADE');
            $table->foreign('seller_id', 'fk_seller_movements_seller')->references('id')->on('users')->onDelete('NO ACTION')->onUpdate('CASCADE');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('role_id', 'users_role_id_foreign')->references('id')->on('roles')->onDelete('CASCADE')->onUpdate('NO ACTION');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('users_role_id_foreign');
        });

        Schema::table('seller_inventory_movements', function (Blueprint $table) {
            $table->dropForeign('fk_seller_movements_assignment');
            $table->dropForeign('fk_seller_movements_product_lot');
            $table->dropForeign('fk_seller_movements_seller');
        });

        Schema::table('seller_inventory_assignments', function (Blueprint $table) {
            $table->dropForeign('fk_seller_inventory_assignments_seller');
        });

        Schema::table('seller_inventory_assignment_lots', function (Blueprint $table) {
            $table->dropForeign('fk_assignment_lots_assignment');
            $table->dropForeign('fk_assignment_lots_product_lot');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign('sales_user_id_foreign');
        });

        Schema::table('sale_products', function (Blueprint $table) {
            $table->dropForeign('fk_sale_products');
            $table->dropForeign('sale_products_sale_id_foreign');
        });

        Schema::table('sale_product_lots', function (Blueprint $table) {
            $table->dropForeign('fk_sale_product_lots_product_lot');
            $table->dropForeign('fk_sale_product_lots_sale_product');
        });

        Schema::table('raw_material_movements', function (Blueprint $table) {
            $table->dropForeign('fk_rmm_lot');
            $table->dropForeign('fk_rmm_raw_material');
        });

        Schema::table('raw_material_lots', function (Blueprint $table) {
            $table->dropForeign('fk_rml_material');
            $table->dropForeign('fk_rml_purchase');
            $table->dropForeign('fk_rml_supplier');
            $table->dropForeign('fk_rml_warehouse');
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->dropForeign('fk_purchase_supplier');
        });

        Schema::table('purchase_items', function (Blueprint $table) {
            $table->dropForeign('fk_purchase_items_material');
            $table->dropForeign('fk_purchase_items_purchase');
        });

        Schema::table('purchase_boning', function (Blueprint $table) {
            $table->dropForeign('fk_purchase_boning_purchase');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign('fk_products_cut');
            $table->dropForeign('fk_products_manufactured');
            $table->dropForeign('products_type_id_foreign');
        });

        Schema::table('production_order_yields', function (Blueprint $table) {
            $table->dropForeign('fk_production_order_yields_order');
        });

        Schema::table('production_order_products', function (Blueprint $table) {
            $table->dropForeign('fk_pop_order');
            $table->dropForeign('fk_pop_recipe');
            $table->dropForeign('fk_production_manufactured');
        });

        Schema::table('production_order_items', function (Blueprint $table) {
            $table->dropForeign('production_order_items_ibfk_1');
            $table->dropForeign('production_order_items_ibfk_2');
        });

        Schema::table('product_recipes', function (Blueprint $table) {
            $table->dropForeign('fk_recipes_manufactured');
        });

        Schema::table('product_recipe_items', function (Blueprint $table) {
            $table->dropForeign('fk_recipe_item_material');
            $table->dropForeign('fk_recipe_item_recipe');
        });

        Schema::table('product_lots', function (Blueprint $table) {
            $table->dropForeign('fk_product_lots_product');
            $table->dropForeign('fk_product_lots_production_order');
            $table->dropForeign('fk_product_lots_warehouse');
        });

        Schema::table('permission_role', function (Blueprint $table) {
            $table->dropForeign('permission_role_permission_id_foreign');
            $table->dropForeign('permission_role_role_id_foreign');
        });

        Schema::table('payment_sale', function (Blueprint $table) {
            $table->dropForeign('payment_sale_payment_id_foreign');
            $table->dropForeign('payment_sale_sale_id_foreign');
        });

        Schema::table('inventory_movements', function (Blueprint $table) {
            $table->dropForeign('fk_inventory_movements_product');
            $table->dropForeign('inventory_movements_inventory_id_foreign');
            $table->dropForeign('inventory_movements_sale_id_foreign');
        });

        Schema::table('inventories', function (Blueprint $table) {
            $table->dropForeign('fk_inventories_product');
            $table->dropForeign('inventories_user_id_foreign');
        });

        Schema::table('dashboard_submenus', function (Blueprint $table) {
            $table->dropForeign('dashboard_submenus_section_id_foreign');
        });

        Schema::table('dashboard_links', function (Blueprint $table) {
            $table->dropForeign('dashboard_links_permission_id_foreign');
            $table->dropForeign('dashboard_links_submenu_id_foreign');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign('customers_user_id_foreign');
        });

        Schema::table('customer_product_prices', function (Blueprint $table) {
            $table->dropForeign('fk_customer_product_prices_customer');
            $table->dropForeign('fk_customer_product_prices_product');
        });

        Schema::table('customer_credit_settings', function (Blueprint $table) {
            $table->dropForeign('fk_customer_credit_customer');
        });

        Schema::table('account_receivables', function (Blueprint $table) {
            $table->dropForeign('fk_ar_customer');
            $table->dropForeign('fk_ar_sale');
            $table->dropForeign('fk_ar_seller');
        });

        Schema::table('account_receivable_payments', function (Blueprint $table) {
            $table->dropForeign('fk_arp_account');
            $table->dropForeign('fk_arp_payment');
            $table->dropForeign('fk_arp_user');
        });
    }
}
