# DEXPAY for PrestaShop

![DEXPAY](https://dexpay.africa/logo.png)

Accept Mobile Money and Card payments in your PrestaShop store with DEXPAY - the leading payment gateway for Africa.

[![PrestaShop](https://img.shields.io/badge/PrestaShop-1.7%2B-pink)](https://www.prestashop.com/)
[![PHP](https://img.shields.io/badge/PHP-7.2%2B-777BB4)](https://php.net/)
[![License](https://img.shields.io/badge/License-AFL%203.0-blue)](LICENSE)

## ✨ Features

- 💳 **Card Payments** - Visa, Mastercard
- 📱 **Mobile Money** - Wave, Orange Money, MTN Money, Moov Money, Free Money, Wizall
- 🌍 **15+ African Countries** - Senegal, Ivory Coast, Mali, Cameroon, and more
- 🔒 **Secure** - PCI DSS compliant, encrypted transactions
- 🧪 **Sandbox Mode** - Test payments without real money
- ⚡ **Real-time Webhooks** - Instant payment notifications
- 🌐 **Multi-language** - French & English included

## 📦 Supported Payment Methods

| Method | Countries |
|--------|-----------|
| 💳 Card (Visa/MC) | All supported countries |
| 🌊 Wave | Senegal, Ivory Coast, Mali, Burkina Faso |
| 🟠 Orange Money | Senegal, Mali, Ivory Coast, Cameroon, Guinea |
| 🟡 MTN Money | Ivory Coast, Cameroon, Benin |
| 🔵 Moov Money | Ivory Coast, Benin, Togo |
| 🟢 Free Money | Senegal |
| 💜 Wizall | Senegal |

## 🌍 Supported Currencies

- **XOF** - West African CFA franc (UEMOA)
- **XAF** - Central African CFA franc (CEMAC)
- **GNF** - Guinean franc

## 🚀 Installation

### Method 1: Upload via Back Office

1. Download the latest release from [GitHub Releases](https://github.com/DEXCHANGE-GROUP/dexpay-prestashop/releases)
2. Go to **Back Office → Modules → Module Manager**
3. Click **Upload a module** and select the ZIP file
4. The module will be installed automatically

### Method 2: Manual Installation

1. Download and extract the module:
```bash
cd /path/to/prestashop/modules/
git clone https://github.com/DEXCHANGE-GROUP/dexpay-prestashop.git dexpay
```

2. Go to **Back Office → Modules → Module Manager**
3. Search for "DEXPAY" and click **Install**

## ⚙️ Configuration

1. Go to **Modules → Module Manager → DEXPAY → Configure**
2. Configure your settings:

| Setting | Description |
|---------|-------------|
| **Sandbox Mode** | Enable for testing (no real charges) |
| **Client Pays Fees** | Add transaction fees to customer's total |
| **Production API Key** | Your live API Key (`pk_live_xxx`) |
| **Production API Secret** | Your live API Secret (`sk_live_xxx`) |
| **Sandbox API Key** | Your test API Key (`pk_test_xxx`) |
| **Sandbox API Secret** | Your test API Secret (`sk_test_xxx`) |
| **Webhook Secret** | Secret for webhook verification |
| **Debug Mode** | Enable logging for troubleshooting |

3. Click **Save**

## 🔑 Getting API Keys

1. Sign up at [app.dexpay.africa](https://app.dexpay.africa/register)
2. Complete your merchant verification
3. Navigate to **API Keys** section
4. Copy your API Key and API Secret

> **💡 Tip:** Use Sandbox keys for testing before going live.

## 🔗 Webhook Configuration

Configure this webhook URL in your [DEXPAY Dashboard](https://app.dexpay.africa):

```
https://your-store.com/module/dexpay/webhook
```

The module will automatically update order statuses when payments are completed, failed, or refunded.

## 🧪 Testing in Sandbox Mode

1. Enable **Sandbox Mode** in the module configuration
2. Enter your Sandbox API credentials
3. Make test purchases on your store
4. Check the [DEXPAY Dashboard](https://app.dexpay.africa) for test transactions

## 📋 Requirements

- PrestaShop 1.7.0 or higher
- PHP 7.2 or higher
- cURL extension enabled
- SSL certificate (HTTPS required)
- Store currency set to XOF, XAF, or GNF

## 🐛 Troubleshooting

### Module not showing at checkout?

1. Check that your store currency is XOF, XAF, or GNF
2. Verify API credentials are entered correctly
3. Enable Debug Mode and check `/var/logs/dexpay.log`

### Webhooks not working?

1. Ensure your webhook URL is accessible
2. Verify the Webhook Secret matches your DEXPAY Dashboard
3. Check server firewall settings

### Orders stuck in pending?

1. Check webhook configuration
2. Verify SSL certificate is valid
3. Review debug logs for errors

## 📝 Changelog

### v1.0.0 (2024)
- Initial release
- Support for Card and Mobile Money payments
- Sandbox mode for testing
- Multi-language support (FR/EN)
- Client support fee option
- Webhook integration

## 📄 License

This module is licensed under the [Academic Free License 3.0 (AFL-3.0)](LICENSE).

## 🆘 Support

- 📧 **Email:** support@dexpay.africa
- 📖 **Documentation:** [docs.dexpay.africa](https://docs.dexpay.africa)
- 🐛 **Issues:** [GitHub Issues](https://github.com/DEXCHANGE-GROUP/dexpay-prestashop/issues)
- 💬 **Dashboard:** [app.dexpay.africa](https://app.dexpay.africa)

---

Made with ❤️ by [DEXPAY](https://dexpay.africa) - Built for Africa. Ready for the world.
