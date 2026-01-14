{**
 * DEXPAY Payment Return Template
 *
 * @author    DEXPAY <support@dexpay.africa>
 * @copyright 2024 DEXPAY
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 *}

<div class="dexpay-payment-return">
    <div class="dexpay-return-icon">
        <i class="material-icons">check_circle</i>
    </div>
    
    <h3>{l s='Thank you for your payment!' mod='dexpay'}</h3>
    
    <div class="dexpay-order-details">
        <p>
            <strong>{l s='Order Reference:' mod='dexpay'}</strong>
            <span>{$order_reference}</span>
        </p>
        <p>
            <strong>{l s='Total Paid:' mod='dexpay'}</strong>
            <span>{$total_paid}</span>
        </p>
        <p>
            <strong>{l s='Status:' mod='dexpay'}</strong>
            <span>{$status}</span>
        </p>
    </div>
    
    <p class="dexpay-info">
        {l s='You will receive an email confirmation shortly.' mod='dexpay'}
    </p>
</div>

<style>
.dexpay-payment-return {
    text-align: center;
    padding: 30px;
    background: #f8f9fa;
    border-radius: 8px;
    margin: 20px 0;
}

.dexpay-return-icon {
    margin-bottom: 20px;
}

.dexpay-return-icon i {
    font-size: 64px;
    color: #4CAF50;
}

.dexpay-payment-return h3 {
    color: #333;
    margin-bottom: 20px;
}

.dexpay-order-details {
    background: #fff;
    padding: 20px;
    border-radius: 6px;
    margin: 20px auto;
    max-width: 400px;
    text-align: left;
}

.dexpay-order-details p {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

.dexpay-order-details p:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.dexpay-info {
    color: #666;
    font-size: 14px;
}
</style>
