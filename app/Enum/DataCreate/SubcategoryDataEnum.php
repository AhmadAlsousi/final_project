<?php

namespace App\Enum\DataCreate;

enum SubcategoryDataEnum :string
{
    case Hospitals = 'المستشفيات';
    case Clinics = 'العيادات';
    case Pharmacies = 'الصيدليات';
    case Emergency_Services = 'خدمات الطوارئ';
    case Schools = 'المدارس';
    case Universities = 'الجامعات';
    case Vocational_Training = 'التدريب المهني';
    case Public_Transport = 'النقل العام';
    case Vehicle_Registration = 'تسجيل المركبات';
    case Driving_Licenses = 'رخص القيادة';
    case Banking = 'الخدمات المصرفية';
    case Taxes = 'الضرائب';
    case Investments = 'الاستثمارات';
    case Court_Services = 'خدمات المحاكم';
    case Notary = 'التوثيق';
    case Legal_Aid = 'المساعدة القانونية';
    case Real_Estate = 'العقارات';
    case Utilities = 'المرافق';
    case Building_Permits = 'تصاريح البناء';
    case Company_Registration = 'تسجيل الشركات';
    case Licenses = 'التراخيص';
    case Trade = 'التجارة';


}
