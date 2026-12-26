<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum BenchmarkCategory: string
{
    case PersonalBlog = 'PERSONAL_BLOG';
    case MachineryAndEquipment = 'MACHINERY_AND_EQUIPMENT';
    case HealthAndWellness = 'HEALTH_AND_WELLNESS';
    case Pets = 'PETS';
    case AutomotiveAndTransportation = 'AUTOMOTIVE_AND_TRANSPORTATION';
    case EducationAndTraining = 'EDUCATION_AND_TRAINING';
    case FoodAndBeverage = 'FOOD_AND_BEVERAGE';
    case RealEstate = 'REAL_ESTATE';
    case Electronics = 'ELECTRONICS';
    case ShoppingAndRetail = 'SHOPPING_AND_RETAIL';
    case PublicAdministration = 'PUBLIC_ADMINISTRATION';
    case ArtAndCrafts = 'ART_AND_CRAFTS';
    case Baby = 'BABY';
    case Gaming = 'GAMING';
    case RestaurantsAndBars = 'RESTAURANTS_AND_BARS';
    case HomeFurnitureAndAppliances = 'HOME_FURNITURE_AND_APPLIANCES';
    case ProfessionalServices = 'PROFESSIONAL_SERVICES';
    case SoftwareAndApps = 'SOFTWARE_AND_APPS';
    case MediaAndEntertainment = 'MEDIA_AND_ENTERTAINMENT';
    case Beauty = 'BEAUTY';
    case SportsFitnessAndOutdoors = 'SPORTS_FITNESS_AND_OUTDOORS';
    case ClothingAndAccessories = 'CLOTHING_AND_ACCESSORIES';
    case TravelAndTourism = 'TRAVEL_AND_TOURISM';
    case Others = 'OTHERS';
    case FinanceAndInvesting = 'FINANCE_AND_INVESTING';
}
