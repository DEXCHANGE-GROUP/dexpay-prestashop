{**
 * DEXPAY Admin Status Template
 *
 * @author    DEXPAY <support@dexpay.africa>
 * @copyright 2024 DEXPAY
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 *}

<div class="panel">
    <div class="panel-heading">
        <i class="icon-info-circle"></i> {l s='DEXPAY Status' mod='dexpay'}
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-8">
                <div class="dexpay-status-grid">
                    <div class="status-item">
                        <span class="status-label">{l s='Mode:' mod='dexpay'}</span>
                        <span class="status-value">
                            {if $is_sandbox}
                                <span class="badge badge-warning">{l s='Sandbox' mod='dexpay'}</span>
                            {else}
                                <span class="badge badge-success">{l s='Production' mod='dexpay'}</span>
                            {/if}
                        </span>
                    </div>
                    
                    <div class="status-item">
                        <span class="status-label">{l s='API Credentials:' mod='dexpay'}</span>
                        <span class="status-value">
                            {if $api_configured}
                                <span class="badge badge-success">✓ {l s='Configured' mod='dexpay'}</span>
                            {else}
                                <span class="badge badge-danger">✗ {l s='Not Configured' mod='dexpay'}</span>
                            {/if}
                        </span>
                    </div>
                    
                    <div class="status-item">
                        <span class="status-label">{l s='Currency:' mod='dexpay'}</span>
                        <span class="status-value">
                            <code>{$current_currency}</code>
                            {if $currency_supported}
                                <span class="badge badge-success">✓ {l s='Supported' mod='dexpay'}</span>
                            {else}
                                <span class="badge badge-danger">✗ {l s='Not Supported' mod='dexpay'}</span>
                            {/if}
                        </span>
                    </div>
                    
                    <div class="status-item">
                        <span class="status-label">{l s='Webhook URL:' mod='dexpay'}</span>
                        <span class="status-value">
                            <code>{$webhook_url}</code>
                            <button type="button" class="btn btn-xs btn-default" onclick="copyToClipboard('{$webhook_url}')">
                                <i class="icon-copy"></i>
                            </button>
                        </span>
                    </div>
                </div>
                
                {if !$currency_supported}
                    <div class="alert alert-danger" style="margin-top: 15px;">
                        <i class="icon-warning"></i>
                        {l s='Your store currency is not supported. Please change to XOF, XAF, or GNF in' mod='dexpay'}
                        <a href="{$link->getAdminLink('AdminLocalization')}">{l s='Localization settings' mod='dexpay'}</a>.
                    </div>
                {/if}
            </div>
            
            <div class="col-lg-4">
                <div class="dexpay-links">
                    <h4><i class="icon-link"></i> {l s='Useful Links' mod='dexpay'}</h4>
                    <ul>
                        <li>
                            <a href="https://app.dexpay.africa" target="_blank">
                                <i class="icon-external-link"></i> {l s='DEXPAY Dashboard' mod='dexpay'}
                            </a>
                        </li>
                        <li>
                            <a href="https://docs.dexpay.africa" target="_blank">
                                <i class="icon-book"></i> {l s='Documentation' mod='dexpay'}
                            </a>
                        </li>
                        <li>
                            <a href="mailto:support@dexpay.africa">
                                <i class="icon-envelope"></i> {l s='Contact Support' mod='dexpay'}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.dexpay-status-grid {
    display: grid;
    gap: 12px;
}

.status-item {
    display: flex;
    align-items: center;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 4px;
}

.status-label {
    font-weight: 600;
    min-width: 150px;
    color: #555;
}

.status-value {
    display: flex;
    align-items: center;
    gap: 8px;
}

.status-value code {
    background: #e9ecef;
    padding: 4px 8px;
    border-radius: 3px;
    font-size: 12px;
}

.dexpay-links {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 6px;
}

.dexpay-links h4 {
    margin-top: 0;
    margin-bottom: 15px;
    color: #333;
}

.dexpay-links ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.dexpay-links li {
    margin-bottom: 10px;
}

.dexpay-links a {
    color: #2fb5d2;
    text-decoration: none;
}

.dexpay-links a:hover {
    text-decoration: underline;
}

.badge {
    display: inline-block;
    padding: 4px 8px;
    font-size: 11px;
    font-weight: 600;
    border-radius: 3px;
}

.badge-success {
    background: #72c279;
    color: #fff;
}

.badge-warning {
    background: #f0ad4e;
    color: #fff;
}

.badge-danger {
    background: #e74c3c;
    color: #fff;
}
</style>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showSuccessMessage('{l s='Copied to clipboard!' mod='dexpay' js=1}');
    });
}
</script>
