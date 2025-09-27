<?php

namespace App\Enum;

enum PermissionEnum: string
{
    case CREATE_CUSTOMER = 'create customer';
    case VIEW_CUSTOMER = 'view customer';
    case UPDATE_CUSTOMER = 'update customer';
    case DELETE_CUSTOMER = 'delete customer';
//service provider
    case CREATE_SERVICE_PROVIDER = 'create service provider';
    case VIEW_SERVICE_PROVIDER = 'view service provider';
    case UPDATE_SERVICE_PROVIDER = 'update service provider';
    case DELETE_SERVICE_PROVIDER = 'delete service provider';
//category
    case CREATE_CATEGORY = 'create category';
    case VIEW_CATEGORY = 'view category';
    case UPDATE_CATEGORY = 'update category';
    case DELETE_CATEGORY = 'delete category';
//sub_category
    case CREATE_SUB_CATEGORY = 'create subcategory';
    case VIEW_SUB_CATEGORY = 'view subcategory';
    case UPDATE_SUB_CATEGORY = 'update subcategory';
    case DELETE_SUB_CATEGORY = 'delete subcategory';
//state
    case CREATE_STATE = 'create state';
    case VIEW_STATE = 'view state';
    case UPDATE_STATE = 'update state';
    case DELETE_STATE = 'delete state';
//city
    case CREATE_CITY = 'create city';
    case VIEW_CITY = 'view city';
    case UPDATE_CITY = 'update city';
    case DELETE_CITY = 'delete city';
//government
    case CREATE_GOVERNMENT = 'create government';
    case VIEW_GOVERNMENT = 'view government';
    case UPDATE_GOVERNMENT = 'update government';
    case DELETE_GOVERNMENT = 'delete government';
//offer
    case CREATE_OFFER = 'create offer';
    case VIEW_OFFER = 'view offer';
    case UPDATE_OFFER = 'update offer';
    case DELETE_OFFER = 'delete offer';
//slider
    case CREATE_SLIDER = 'create slider';
    case VIEW_SLIDER = 'view slider';
    case UPDATE_SLIDER = 'update slider';
    case DELETE_SLIDER = 'delete slider';
//tags
    case CREATE_TAG = 'create tag';
    case VIEW_TAG = 'view tag';
    case UPDATE_TAG = 'update tag';
    case DELETE_TAG = 'delete tag';
    // Role::
    case  CAREATE_ROLE = 'create role';
    case VIEW_ROLE = 'view role';
    case UPDATE_ROLE = 'update role';
    case DELETE_ROLE = 'delete role';
    //About
    case CREATE_ABOUT = 'create about';
    case VIEW_ABOUT = 'view about';
    case UPDATE_ABOUT = 'update about';
    case DELETE_ABOUT = 'delete about';
    //Privacy
    case CREATE_PRIVACY = 'create privacy';
    case VIEW_PRIVACY = 'view privacy';
    case UPDATE_PRIVACY = 'update privacy';
    case DELETE_PRIVACY = 'delete privacy';
//Notification
    case UPDATE_NOTIFICATION = 'update notification';
    case DELETE_NOTIFICATION = 'delete notification';
    case VIEW_NOTIFICATION = 'view notification';
    case CREATE_NOTIFICATION = 'Create notification';
    //Contact
    case VIEW_CONTACT_US = 'view contact us';

    public function guard()
    {
        return match ($this) {
            self::CREATE_CUSTOMER => 'admin',
            self::VIEW_CUSTOMER => 'admin',
            self::UPDATE_CUSTOMER => 'admin',
            self::DELETE_CUSTOMER => 'admin',
            //serviceprovider
            self::CREATE_SERVICE_PROVIDER => 'admin',
            self::VIEW_SERVICE_PROVIDER => 'admin',
            self::UPDATE_SERVICE_PROVIDER => 'admin',
            self::DELETE_SERVICE_PROVIDER => 'admin',
//category
            self::CREATE_CATEGORY => 'admin',
            self::VIEW_CATEGORY => 'admin',
            self::UPDATE_CATEGORY => 'admin',
            self::DELETE_CATEGORY => 'admin',
//subcategory
            self::CREATE_SUB_CATEGORY => 'admin',
            self::VIEW_SUB_CATEGORY => 'admin',
            self::UPDATE_SUB_CATEGORY => 'admin',
            self::DELETE_SUB_CATEGORY => 'admin',
//state
            self::CREATE_STATE => 'admin',
            self::VIEW_STATE => 'admin',
            self::UPDATE_STATE => 'admin',
            self::DELETE_STATE => 'admin',
            //city
            self::CREATE_CITY => 'admin',
            self::VIEW_CITY => 'admin',
            self::UPDATE_CITY => 'admin',
            self::DELETE_CITY => 'admin',
            //government
            self::CREATE_GOVERNMENT => 'admin',
            self::VIEW_GOVERNMENT => 'admin',
            self::UPDATE_GOVERNMENT => 'admin',
            self::DELETE_GOVERNMENT => 'admin',
            //offer
            self::CREATE_OFFER => 'admin',
            self::VIEW_OFFER => 'admin',
            self::UPDATE_OFFER => 'admin',
            self::DELETE_OFFER => 'admin',
            //slider
            self::CREATE_SLIDER => 'admin',
            self::VIEW_SLIDER => 'admin',
            self::UPDATE_SLIDER => 'admin',
            self::DELETE_SLIDER => 'admin',
            //tag
            self::CREATE_TAG => 'admin',
            self::VIEW_TAG => 'admin',
            self::UPDATE_TAG => 'admin',
            self::DELETE_TAG => 'admin',
            //
            self::CAREATE_ROLE => 'admin',
            self::VIEW_ROLE => 'admin',
            self::UPDATE_ROLE => 'admin',
            self::DELETE_ROLE => 'admin',
            self::CREATE_ABOUT => 'admin',
            self::VIEW_ABOUT => 'admin',
            self::UPDATE_ABOUT => 'admin',
            self::DELETE_ABOUT => 'admin',
            self::CREATE_PRIVACY => 'admin',
            self::VIEW_PRIVACY => 'admin',
            self::UPDATE_PRIVACY => 'admin',
            self::DELETE_PRIVACY => 'admin',
//          Notification
            self::DELETE_NOTIFICATION => 'admin',
            self::VIEW_NOTIFICATION => 'admin',
            self::UPDATE_NOTIFICATION => 'admin',
            self::CREATE_NOTIFICATION => 'admin',
//Contact
            self::VIEW_CONTACT_US => 'admin',


//            self::CREATE_STATE => 'admin',
        };
    }
}
