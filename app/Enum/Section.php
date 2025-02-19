<?php

namespace App\Enum;

enum Section : string
{
    case HOME_BANNER = 'home_banner';
    case ABOUT_US = 'about_us';
    case ABOUT_US_ITEMS = 'about_us_items';

    case PROPERTY_SALES = 'property_sales';
    case CUSTOMER_SATISFACTION = 'customer_satisfaction';
    case PROPERTY_TRANSACTION = 'property_transaction';
    case PRICE_REDUCE = 'price_reduce';
    case ABOUT_US_WELCOME_TEXT = 'about_us_welcome_text';
    case OUR_MISSION = 'our_mission';
    case OUR_VISION = 'our_vision';
    case CORE_VALUES = 'core_values';

    case WHY_CHOOSE = 'why_choose';
    case WHY_CHOOSE_ITEMS = 'why_choose_items';
    case READY_TO_MAKE = 'ready_to_make';

    case SHARE_OWNED = 'share_owned';


    public static function getHome()
    {
        return [
            self::HOME_BANNER->value => ['item' => 1, 'type' => 'first'],
            self::ABOUT_US->value => ['item' => 1, 'type' => 'first'],
            self::ABOUT_US_ITEMS->value => ['item' => 4, 'type' => 'get'],
        ];
    }

    public static function getSales()
    {
        return [
            self::PROPERTY_SALES->value => ['item' => 1, 'type' => 'first'],
            self::CUSTOMER_SATISFACTION->value => ['item' => 1, 'type' => 'first'],
            self::PROPERTY_TRANSACTION->value => ['item' => 1, 'type' => 'first'],
            self::PRICE_REDUCE->value => ['item' => 1, 'type' => 'first'],
            self::ABOUT_US_WELCOME_TEXT->value => ['item' => 1, 'type' => 'first'],
            self::OUR_MISSION->value => ['item' => 1, 'type' => 'first'],
            self::OUR_VISION->value => ['item' => 1, 'type' => 'first'],
            self::CORE_VALUES->value => ['item' => 1, 'type' => 'first'],
        ];
    }
    public static function getWhyChoose(){
        return [
            self::WHY_CHOOSE->value => ['item' => 1, 'type' => 'first'],
            self::WHY_CHOOSE_ITEMS->value => ['item' => 3, 'type' => 'get'],
        ];
    }
    public static function getReadyToMake(){
        return [
            self::READY_TO_MAKE->value => ['item' => 1, 'type' => 'first'],
        ];
    }
}
