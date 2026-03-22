# WhatsApp Notifications Setup Guide

This guide explains how to configure WhatsApp notifications for order alerts in Raondi Commerce.

## Overview

The system sends WhatsApp notifications for:
1. **New Order Alerts** - Notifies shop owners when orders are placed
2. **Order Confirmations** - Notifies customers when their orders are confirmed
3. **Status Updates** - Notifies customers when order status changes

## Configuration Steps

### 1. Get WhatsApp Business API Access

1. Go to [Meta for Developers](https://developers.facebook.com/)
2. Create a WhatsApp Business Account
3. Get your:
   - Access Token
   - Phone Number ID
   - WhatsApp Business Phone Number

### 2. Configure Environment Variables

Add these to your `.env` file:

```env
# WhatsApp Configuration
WHATSAPP_TOKEN=your_whatsapp_access_token
WHATSAPP_PHONE_ID=your_whatsapp_phone_id
WHATSAPP_FROM=your_whatsapp_from_number
WHATSAPP_ADMIN_NUMBER=254700000000
```

### 3. Verify Shop Owner Phone Numbers

Ensure each shop owner has a phone number in the `users` table:

```sql
UPDATE users SET phone = '254712345678' WHERE id IN (SELECT owner_id FROM shops);
```

### 4. Test WhatsApp Templates

The system uses these WhatsApp templates:
- `new_order_notification` - For shop owners
- `order_confirmation` - For customers
- `order_pending`, `order_processing`, `order_paid`, etc. - For status updates

## Notification Flow

### When Order is Placed
1. Customer completes checkout
2. Order is created in database
3. **OrderObserver** triggers `created()` method
4. WhatsApp notifications sent to:
   - **Shop Owner**: Order details with customer info
   - **Customer**: Order confirmation with details

### When Order Status Changes
1. Admin updates order status in Filament panel
2. **OrderObserver** triggers `saved()` method
3. WhatsApp notification sent to customer with new status

## Message Templates

### Shop Owner Notification
```
🛒 New Order Alert - [Shop Name]

Order #[Order Number]
Customer: [Customer Name] ([Customer Phone])
Total: KES [Amount]
Payment: [Payment Method]

Please check your admin panel for details.
```

### Customer Confirmation
```
✅ Thank you [Customer Name] for your order!

Order Number: [Order Number]
Total: KES [Amount]
Payment Method: [Payment Method]

We'll process your order shortly. Thank you for shopping with us!
```

## Troubleshooting

### Common Issues

1. **Notifications not sending**
   - Check WhatsApp API credentials in `.env`
   - Verify phone numbers include country code (254 for Kenya)
   - Check logs: `php artisan log:tail`

2. **Shop owner not receiving notifications**
   - Verify shop owner has phone number in users table
   - Check shop has assigned owner: `SELECT * FROM shops WHERE owner_id IS NULL`

3. **Customer not receiving notifications**
   - Verify customer phone number is in `orders.customer_phone`
   - Check phone format (should be: 254712345678)

### Debug Commands

```bash
# Check WhatsApp config
php artisan config:cache
php artisan tinker
>>> config('services.whatsapp')

# Test WhatsApp service
php artisan tinker
>>> app(App\Services\WhatsAppService::class)->sendTemplate('254712345678', 'Test message', 'test_template')

# Check shop owner phone numbers
php artisan tinker
>>> App\Models\Shop::with('owner')->get()->map(fn($shop) => [$shop->name, $shop->owner?->phone])
```

## Requirements

- WhatsApp Business API access
- Valid phone numbers with country codes
- Shop owners must be assigned to shops
- Customers must provide phone numbers during checkout

## Security Notes

- Store WhatsApp credentials securely in environment variables
- Never commit `.env` file to version control
- Use HTTPS for all webhook endpoints
- Validate phone numbers before storing

## Support

For issues:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Verify WhatsApp API status
3. Test with valid phone numbers
4. Ensure all environment variables are set correctly
