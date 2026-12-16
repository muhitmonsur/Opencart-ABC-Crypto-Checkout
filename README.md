# Binance and crypto checkout
The **Binance and crypto checkout**, powered by **Payerurl**, is 
a cryptocurrency payment processor designed for **Opencart**. 
It allows merchants or website owners to **receive customer 
payments directly** into their crypto wallets or binance 
account without relying on a third-party account.  

Live Demo:  [*Click Here*](https://opencart.payerurl.com/)

**Supported Cryptocurrencies & Payment Methods**  

✅ **Binance Payment**  
✅ **USDT BEP20**  
✅ **USDT TRC20**  
✅ **USDT ERC20**  
✅ **USDC ERC20**  
✅ **USDC BEP20**   
✅ **Bitcoin (BTC)**  
✅ **Ethereum (ETH)**  
 

This plugin acts as a **Binance Opencart Bridge**, enabling seamless **Binance QR Code Payment** transactions within Opencart. Merchants can accept crypto payments **without customers leaving the website**, ensuring a smooth and efficient checkout experience.

**How It Works**  
- The **Binance and crypto checkout** automatically converts fiat currencies into **USDT, USDC, ETH or BTC** using live exchange rates at the time of the transaction.  
- The plugin sends a **payment confirmation response** via API to update the order status to **"Processing"** in website order.  

**Payerurl Dashboard Integration**  
Merchants/store owner can integrate their **Binance user account** directly in the **[*Payerurl dashboard*](https://dash.payerurl.com/)** using the **Binance account setup**. This allows them to receive customer payments **directly to their Binance account** without intermediaries. 

**Payerurl Dashboard Integration**  
Merchants can integrate their **Binance account** directly in the **[*Payerurl dashboard*](https://dash.payerurl.com/)** using the **Binance API**. This allows them to receive customer offchain/binance internal payments **directly to their wallet** without intermediaries. 

Ideal for businesses seeking a **secure, efficient, and fully automated** cryptocurrency payment solution in **Opencart**. 🚀



Prerequisites
---
* For the Integration process with Binance and crypto checkout, users must require to have  Opencart version 4.x
* If you don’t have an account on Payerurl, then make sure to [*sign up*](https://dash.payerurl.com/register). 


### Installation Of Plugin
---
1. **Download ABC Crypto Checkout opencart plugin** 
	
	a. **Download from GitHub.**<br> 
		* Download zip file from this repo and make sure that you download the latest version of this plugin. Click here for the [latest release](https://github.com/muhitmonsur/Opencart-ABC-Crypto-Checkout).<br> 
		* Make sure that the release is compatible with your Opencart version.<br> 
		* Extract the zip file. Now select all the folders like admin,catalog, install.json and compress them and name it as **Binance-and-crypto-checkout.ocmod.zip** .<br>
	
	b. **Download from OpenCart.**<br> 
		* Visit this url for official [opencart ABC Crypto Checkout plugin](https://www.opencart.com/index.php?route=marketplace/extension/info&extension_id=47019&filter_search=binance&filter_category_id=3)<br> 
		* You will get zip file once your download gets finished, Make sure that the file name must be Binance-and-crypto-checkout.ocmod.zip and it must be compatible with your Opencart version.
		
2. Go to the admin panel left sidebar -> Extensions -> installer -> click on upload -> select **Binance-and-crypto-checkout.ocmod.zip** from your path and upload it
3. After uploading the file seek for **Binance and crypto checkout** then click **‘+’** at the end of the same row to add the Binance and crypto checkout.
4. Go to the admin panel left sidebar -> Extensions -> Extensions -> select **'payments'** from **"choose the extension type"** selection. You will see all payment methods extension there. Find **'Binance and crypto checkout'** and click on **'+'** at end of the same line to enable it.
5. Go to the admin panel left sidebar -> Extensions -> Extensions -> select **'Modules'** from **"choose the extension type"** selection. You will see extensions of all the modules there.Find **Binance and crypto checkout** and click **'+'** at the end of the same row to enable it. Then find **'Add Binance and crypto checkout Menu'** and click **'+'** at end of the row to add the Binance and crypto checkout menu in the left sidebar.
6. Plugin is installed to your Opencart store, follow the below instructions to fully activate it.

## Plugin Configuration

* Go to the admin panel left sidebar -> Extensions -> Extensions -> select **'payment'** from **"choose the extension type"** selection. Find **'Binance and crypto checkout'** payment extension and click on **'pencil'** at end of the same line to edit it.
* Go to [*Payerurl*](https://payerurl.com) website and login to your account and get your API key from there. If you find any trouble to get your api then [*click here*](https://dash.payerurl.com/)
* Get back to the Opencart ABC Crypto Checkout page and paste API key in the box and fill your Password in the box.
* You will find the first option **"Extension Status"**. Select it to **Enabled**.
* Click on the **Save** on right top of the page.
* In the last tab of **Order status** you can select one of your own status about what you want to show to customers when they successfully made out payment. 
(select appropriately because it will appear once payment gets done)


Uninstall Plugin
---
1. Go to the admin panel left sidebar -> Extensions -> Extensions -> select **'Modules'** from **"choose the extension type"** selection. You will see extensions of all the modules there.Find **'Binance and crypto checkout'** and click **'-'** at the end of the same row to disable it. Then find **'Add ABC Crypto Checkout Menu'** and click **'-'** at end of the row to remove the Binance and crypto checkout menu in the left sidebar.
2. Go to the admin panel left sidebar -> Extensions -> Extensions -> select **'payments'** from **"choose the extension type"** selection. You will see all payment methods extension there. Find **'Binance and crypto checkout'** and click on **'-'** at end of the same line to disable it.
3. Go to the admin panel left sidebar -> Extensions -> installer -> file, then seek for **'Binance and crypto checkout for checkout'** then click **'-'** at the end of the same row to disable the Binance and crypto checkout plugin then click on **'Delete symbol'**. to remove the Binance and crypto checkout plugin.

Security
---
* The payment callback (`extension/payerurl/payment/payerurl.ipn`) only accepts requests once **both** the API key and the secret key are saved in the extension settings. Until then every callback is rejected, so make sure to save your credentials before enabling the payment method.
* Callbacks must carry a valid `Authorization: Bearer base64(public_key:signature)` header, where the signature is an HMAC-SHA256 of the callback fields signed with your secret key. Requests that fail this check are rejected with HTTP 400.
* A callback can only update orders that were placed with **Binance and crypto checkout**. Orders paid with any other payment method are never touched.
* Select an **Order status** in the extension settings; callbacks are rejected while none is selected.
* If your server strips the `Authorization` header (some Apache/CGI setups do), add `SetEnvIf Authorization "(.*)" HTTP_AUTHORIZATION=$1` to your `.htaccess` so callbacks can be verified.
* To report a security issue, contact the Payerurl team via Telegram [@payerurl](https://t.me/payerurl).

See [CHANGELOG.md](CHANGELOG.md) for release notes.
