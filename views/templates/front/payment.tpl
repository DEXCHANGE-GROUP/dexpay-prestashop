{**
 * DEXPAY Payment Template
 *
 * @author    DEXPAY <support@dexpay.africa>
 * @copyright 2024 DEXPAY
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 *}

<div class="dexpay-payment-info">
    <p class="dexpay-description">
        {l s='Pay securely with Mobile Money or Card via DEXPAY.' mod='dexpay'}
    </p>
    
    <div class="dexpay-payment-methods">
        <p class="dexpay-methods-title">{l s='Accepted Payment Methods:' mod='dexpay'}</p>
        <div class="dexpay-methods-icons">
            <img src="https://dexchange-s3.s3.eu-north-1.amazonaws.com/icons/card.png" alt="Card" title="Visa / Mastercard" class="dexpay-icon" />
            <img src="https://dexchange-s3.s3.eu-north-1.amazonaws.com/icons/wave.png" alt="Wave" title="Wave" class="dexpay-icon" />
            <img src="https://dexchange-s3.s3.eu-north-1.amazonaws.com/icons/om.png" alt="Orange Money" title="Orange Money" class="dexpay-icon" />
            <img src="https://dexchange-s3.s3.eu-north-1.amazonaws.com/icons/mtn.png" alt="MTN Money" title="MTN Money" class="dexpay-icon" />
            <img src="https://dexchange-s3.s3.eu-north-1.amazonaws.com/icons/moov.png" alt="Moov Money" title="Moov Money" class="dexpay-icon" />
            <img src="https://dexchange-s3.s3.eu-north-1.amazonaws.com/icons/fm.png" alt="Free Money" title="Free Money" class="dexpay-icon" />
        </div>
    </div>
</div>

<style>
.dexpay-payment-info {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    margin-top: 10px;
}

.dexpay-description {
    color: #666;
    font-size: 14px;
    margin-bottom: 15px;
}

.dexpay-payment-methods {
    background: #fff;
    padding: 12px 15px;
    border-radius: 6px;
    border: 1px solid #e9ecef;
}

.dexpay-methods-title {
    font-size: 12px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 10px;
    font-weight: 600;
}

.dexpay-methods-icons {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
}

.dexpay-icon {
    height: 32px;
    width: auto;
    border-radius: 4px;
    background: #f8f9fa;
    padding: 4px;
    border: 1px solid #e0e0e0;
    transition: transform 0.2s ease;
}

.dexpay-icon:hover {
    transform: scale(1.05);
}
</style>
