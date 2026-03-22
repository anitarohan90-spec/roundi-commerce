# Shop Owner Setup Guide

This guide helps set up shop owners with full access to all features and WhatsApp notifications.

## 🚨 Current Issues Fixed

### 1. Shop Owner Login Issue
**Problem**: Shop owners unable to login to admin panel
**Solution**: Ensure proper user setup and shop ownership

### 2. Missing Resources
**Problem**: No access to Collection Points, Drivers, Assignments
**Solution**: Added all resources to shop panel

### 3. WhatsApp Notifications
**Problem**: No alerts for operations
**Solution**: Comprehensive notification system implemented

## 📋 Setup Checklist

### Step 1: Create Shop Owner User
```sql
-- Create shop owner user
INSERT INTO users (name, email, password, role, phone, created_at, updated_at) 
VALUES ('John Owner', 'john@shop.com', 'hashed_password', 'shop_owner', '254712345678', NOW(), NOW());

-- Assign user to shop
UPDATE shops SET owner_id = [user_id] WHERE id = [shop_id];
```

### Step 2: Verify Shop Owner Access
```bash
# Test user has shop ownership
php artisan tinker
>>> $user = App\Models\User::find([user_id]);
>>> $user->isShopOwner(); // Should return true
>>> $user->ownedShop; // Should return shop object
```

### Step 3: Configure WhatsApp
Add to `.env`:
```env
WHATSAPP_TOKEN=your_whatsapp_access_token
WHATSAPP_PHONE_ID=your_phone_id
WHATSAPP_FROM=254700000000
WHATSAPP_ADMIN_NUMBER=254700000000
```

## 🎯 Features Now Available

### Collection Points Management
- **URL**: `/manage/{shop-slug}/collection-points`
- **Features**: Add/edit/delete collection points
- **WhatsApp**: Notifies shop owner when new point added

### Drivers Management  
- **URL**: `/manage/{shop-slug}/drivers`
- **Features**: Add/edit drivers, vehicle details, online status
- **WhatsApp**: Notifies shop owner when driver registers

### Assignments Management
- **URL**: `/manage/{shop-slug}/assignments`
- **Features**: Assign drivers to collection points
- **WhatsApp**: Notifies drivers of new assignments

### Customer Management
- **URL**: `/manage/{shop-slug}/customers`
- **Features**: View customer details, orders
- **WhatsApp**: Notifies shop owner of new customers

## 📱 WhatsApp Notifications

### All Notifications Working:

1. **New Order** → Shop Owner + Customer
2. **Order Status Changes** → Customer
3. **New Driver** → Shop Owner
4. **New Collection Point** → Shop Owner
5. **New Customer** → Shop Owner
6. **Driver Assignment** → Driver
7. **Order Assignment to Driver** → Driver

### Message Examples:

**New Driver Alert**:
```
👨‍💼 New Driver Registered - Shop Name

Driver: John Driver
Phone: 254712345678
Vehicle: motorcycle (ABC123)
License: DRV001
Collection Point: Main Branch

Please review and approve the driver.
```

**New Assignment Alert**:
```
📍 New Assignment - Main Branch

Hi John Driver,
You have been assigned to:
Collection Point: Main Branch
Address: 123 Main St, Nairobi

Please check your dashboard for orders.
```

## 🔧 Troubleshooting

### Shop Owner Can't Login
1. Check user role is `shop_owner`
2. Verify shop has `owner_id` set
3. Clear caches: `php artisan optimize:clear`
4. Check logs: `php artisan log:tail`

### WhatsApp Not Working
1. Verify API credentials in `.env`
2. Check phone numbers include country code
3. Test with: `php artisan tinker`
```php
>>> app(App\Services\WhatsAppService::class)
    ->sendTemplate('254712345678', 'Test message', 'test_template');
```

### Resources Not Showing
1. Clear config cache: `php artisan config:clear`
2. Check user permissions
3. Verify resources registered in `ShopPanelProvider`

## 🚀 Quick Test Commands

```bash
# Test shop owner access
php artisan tinker
>>> $user = App\Models\User::where('email', 'shop-owner@example.com')->first();
>>> $user->canAccessPanel(app(Filament\Panel::make('shop'));

# Test notifications
php artisan tinker
>>> $shop = App\Models\Shop::first();
>>> app(App\Services\NotificationService::class)
    ->notifyNewCollectionPoint($shop->collectionPoints()->first());

# Check all observers registered
php artisan tinker
>>> dd(app('events')->getListeners());
```

## 📞 Support

If issues persist:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Verify database connections
3. Test WhatsApp API status
4. Check Filament panel configuration

All features should now be fully functional with real-time WhatsApp notifications!
