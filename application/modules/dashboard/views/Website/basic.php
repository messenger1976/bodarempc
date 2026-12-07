<?php
$website = isset($website) && is_array($website) ? $website : array();
?>
<div class="content website">
    <div class="container-fluid">

        <section class="wco-hero">
            <div class="wco-hero__copy">
                <p class="wco-hero__eyebrow">Website Content</p>
                <h2><?php echo $this->lang->line('dash_websitebasic_panel_title'); ?></h2>
                <p>Update branding, contact details, and public site settings used across bodare.com. (*) <?php echo $this->lang->line('dash_gpanel_mfar'); ?></p>
            </div>
            <div class="wco-hero__actions">
                <a href="<?php echo base_url(); ?>" target="_blank" rel="noopener" class="btn btn-outline-light btn-sm">
                    <i class="material-icons">open_in_new</i> View Website
                </a>
                <a href="<?php echo base_url('dashboard/website/emailsettings'); ?>" class="btn btn-light btn-sm">
                    <i class="material-icons">mail</i> Email/SMTP
                </a>
            </div>
        </section>

        <?php foreach ($website as $web): ?>
        <form id="webBasicForm" class="form-horizontal wco-basic-form" action="<?php echo base_url(); ?>dashboard/website/updatebasic" method="post" enctype="multipart/form-data">

            <section class="wco-panel wco-basic-panel">
                <div class="wco-panel__head">
                    <h3>Brand Media</h3>
                    <p>Favicon and logo shown in the public site header and browser tab</p>
                </div>
                <div class="row gy-4 coop-media-upload-row">
                    <div class="col-md-6">
                        <div class="coop-media-upload">
                            <div class="coop-media-preview">
                                <img class="favicon" id="faviconPreview" src="<?php echo base_url(); ?>images/website/<?php echo htmlspecialchars($web->favicon, ENT_QUOTES, 'UTF-8'); ?>" alt="Favicon">
                            </div>
                            <div class="form-group">
                                <label class="form-label"><?php echo $this->lang->line('dash_gpanel_sfavicon'); ?></label>
                                <div class="form-control-wrap">
                                    <button type="button" class="btn btn-primary btn-block image_select_btn" data-target-input="#favicon">
                                        <em class="icon ni ni-camera"></em>
                                        <span><?php echo $this->lang->line('dash_gpanel_sfavicon'); ?></span>
                                    </button>
                                    <input type="file" id="favicon" name="favicon" class="coop-file-input" accept="image/*" data-preview="#faviconPreview">
                                    <span class="form-note coop-file-name" data-for="#favicon">No file selected</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="coop-media-upload">
                            <div class="coop-media-preview">
                                <img class="logo" id="logoPreview" src="<?php echo base_url(); ?>images/website/<?php echo htmlspecialchars($web->logo, ENT_QUOTES, 'UTF-8'); ?>" alt="Logo">
                            </div>
                            <div class="form-group">
                                <label class="form-label"><?php echo $this->lang->line('dash_gpanel_slogo'); ?></label>
                                <div class="form-control-wrap">
                                    <button type="button" class="btn btn-primary btn-block image_select_btn" data-target-input="#logo">
                                        <em class="icon ni ni-camera"></em>
                                        <span><?php echo $this->lang->line('dash_gpanel_slogo'); ?></span>
                                    </button>
                                    <input type="file" id="logo" name="logo" class="coop-file-input" accept="image/*" data-preview="#logoPreview">
                                    <span class="form-note coop-file-name" data-for="#logo">No file selected</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="wco-panel wco-basic-panel">
                <div class="wco-panel__head">
                    <h3>Site Identity</h3>
                    <p>Title, slogan, theme color, and currency used across the website</p>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group label-floating">
                            <label class="control-label" for="title"><?php echo $this->lang->line('dash_gpanel_webtitle'); ?> (*)</label>
                            <input id="title" name="title" type="text" class="form-control" value="<?php echo htmlspecialchars($web->title, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group label-floating">
                            <label class="control-label" for="tag"><?php echo $this->lang->line('dash_gpanel_webtag'); ?> (*)</label>
                            <input id="tag" name="tag" type="text" class="form-control" value="<?php echo htmlspecialchars($web->tag, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group label-floating">
                            <label class="control-label" for="email"><?php echo $this->lang->line('dash_gpanel_adminemail'); ?></label>
                            <input id="email" name="email" type="text" class="form-control" value="<?php echo htmlspecialchars($web->email, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating">
                            <label class="control-label" for="color"><?php echo $this->lang->line('dash_gpanel_themecolor'); ?></label>
                            <input id="color" name="color" type="text" class="colorSelect form-control" value="<?php echo htmlspecialchars($web->color, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating">
                            <label class="form-label" for="currency"><?php echo $this->lang->line('dash_gpanel_webcurrency'); ?> (*)</label>
                            <div class="form-control-wrap">
                                <select class="form-select form-control form-control-lg" data-ui="lg" data-search="on" id="currency" name="currency" required>
                                    <option selected value="<?php echo htmlspecialchars($web->currency, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($web->currency, ENT_QUOTES, 'UTF-8'); ?></option>
                                    <option value="DZD">Algeria Dinars </option>
                                    <option value="ARP">Argentina Pesos </option>
                                    <option value="AUD">Australia Dollars </option>
                                    <option value="ATS">Austria Schillings </option>
                                    <option value="BSD">Bahamas Dollars </option>
                                    <option value="BBD">Barbados Dollars </option>
                                    <option value="BDT">Bangladesh Taka </option>
                                    <option value="BEF">Belgium Francs </option>
                                    <option value="BMD">Bermuda Dollars </option>
                                    <option value="BRR">Brazil Real </option>
                                    <option value="BGL">Bulgaria Lev </option>
                                    <option value="CAD">Canada Dollars </option>
                                    <option value="CLP">Chile Pesos </option>
                                    <option value="CNY">China Yuan Renmimbi </option>
                                    <option value="CYP">Cyprus Pounds </option>
                                    <option value="CSK">Czech Republic Koruna </option>
                                    <option value="DKK">Denmark Kroner </option>
                                    <option value="NLG">Dutch Guilders </option>
                                    <option value="XCD">Eastern Caribbean Dollars </option>
                                    <option value="EGP">Egypt Pounds </option>
                                    <option value="EUR">Euro </option>
                                    <option value="FJD">Fiji Dollars </option>
                                    <option value="FIM">Finland Markka </option>
                                    <option value="FRF">France Francs </option>
                                    <option value="DEM">Germany Deutsche Marks </option>
                                    <option value="GRD">Greece Drachmas </option>
                                    <option value="HKD">Hong Kong Dollars </option>
                                    <option value="HUF">Hungary Forint </option>
                                    <option value="ISK">Iceland Krona </option>
                                    <option value="INR">India Rupees </option>
                                    <option value="IDR">Indonesia Rupiah </option>
                                    <option value="IEP">Ireland Punt </option>
                                    <option value="ILS">Israel New Shekels </option>
                                    <option value="ITL">Italy Lira </option>
                                    <option value="JMD">Jamaica Dollars </option>
                                    <option value="JPY">Japan Yen </option>
                                    <option value="JOD">Jordan Dinar </option>
                                    <option value="KRW">Korea (South) Won </option>
                                    <option value="LBP">Lebanon Pounds </option>
                                    <option value="LUF">Luxembourg Francs </option>
                                    <option value="MYR">Malaysia Ringgit </option>
                                    <option value="MXP">Mexico Pesos </option>
                                    <option value="NLG">Netherlands Guilders </option>
                                    <option value="NZD">New Zealand Dollars </option>
                                    <option value="NOK">Norway Kroner </option>
                                    <option value="PKR">Pakistan Rupees </option>
                                    <option value="PHP">Philippines Pesos </option>
                                    <option value="PLZ">Poland Zloty </option>
                                    <option value="PTE">Portugal Escudo </option>
                                    <option value="ROL">Romania Leu </option>
                                    <option value="RUR">Russia Rubles </option>
                                    <option value="SAR">Saudi Arabia Riyal </option>
                                    <option value="SGD">Singapore Dollars </option>
                                    <option value="SKK">Slovakia Koruna </option>
                                    <option value="ZAR">South Africa Rand </option>
                                    <option value="KRW">South Korea Won </option>
                                    <option value="ESP">Spain Pesetas </option>
                                    <option value="SDD">Sudan Dinar </option>
                                    <option value="SEK">Sweden Krona </option>
                                    <option value="CHF">Switzerland Francs </option>
                                    <option value="TWD">Taiwan Dollars </option>
                                    <option value="THB">Thailand Baht </option>
                                    <option value="TTD">Trinidad and Tobago Dollars </option>
                                    <option value="TRL">Turkey Lira </option>
                                    <option value="GBP">United Kingdom Pounds </option>
                                    <option value="USD">USD United States Dollars </option>
                                    <option value="VEB">Venezuela Bolivar </option>
                                    <option value="ZMK">Zambia Kwacha </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="wco-panel wco-basic-panel">
                <div class="wco-panel__head">
                    <h3>Location &amp; Map</h3>
                    <p>Address details and Google Map settings for the Contact and homepage map</p>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group label-floating">
                            <label class="control-label" for="map"><?php echo $this->lang->line('dash_gpanel_webmap'); ?></label>
                            <input id="map" name="map" type="text" class="form-control" value="<?php echo htmlspecialchars($web->map, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group label-floating">
                            <label class="control-label" for="mapapi"><?php echo $this->lang->line('dash_gpanel_googlemapapi'); ?></label>
                            <input id="mapapi" name="mapapi" type="text" class="form-control" value="<?php echo htmlspecialchars($web->mapapi, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group label-floating">
                            <label class="control-label" for="city"><?php echo $this->lang->line('dash_gpanel_city'); ?></label>
                            <input id="city" name="city" type="text" class="form-control" value="<?php echo htmlspecialchars($web->city, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating">
                            <label class="control-label" for="country"><?php echo $this->lang->line('dash_gpanel_country'); ?></label>
                            <input id="country" name="country" type="text" class="form-control" value="<?php echo htmlspecialchars($web->country, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating">
                            <label class="control-label" for="postal"><?php echo $this->lang->line('dash_gpanel_zone'); ?></label>
                            <input id="postal" name="postal" type="text" class="form-control" value="<?php echo htmlspecialchars($web->postal, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                </div>
            </section>

            <section class="wco-panel wco-basic-panel">
                <div class="wco-panel__head">
                    <h3>Social Links</h3>
                    <p>Links shown in the public site top bar and footer</p>
                </div>
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="facebook"><?php echo $this->lang->line('dash_gpanel_facebook'); ?></label>
                            <input type="text" id="facebook" name="facebook" class="form-control" value="<?php echo htmlspecialchars($web->facebook, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="twitter"><?php echo $this->lang->line('dash_gpanel_twitter'); ?></label>
                            <input type="text" id="twitter" name="twitter" class="form-control" value="<?php echo htmlspecialchars($web->twitter, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="googleplus"><?php echo $this->lang->line('dash_gpanel_googleplus'); ?></label>
                            <input type="text" id="googleplus" name="googleplus" class="form-control" value="<?php echo htmlspecialchars($web->googleplus, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="linkedin"><?php echo $this->lang->line('dash_gpanel_linkedin'); ?></label>
                            <input type="text" id="linkedin" name="linkedin" class="form-control" value="<?php echo htmlspecialchars($web->linkedin, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="youtube"><?php echo $this->lang->line('dash_gpanel_youtube'); ?></label>
                            <input type="text" id="youtube" name="youtube" class="form-control" value="<?php echo htmlspecialchars($web->youtube, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="pinterest"><?php echo $this->lang->line('dash_gpanel_pinterest'); ?></label>
                            <input type="text" id="pinterest" name="pinterest" class="form-control" value="<?php echo htmlspecialchars($web->pinterest, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="instagram"><?php echo $this->lang->line('dash_gpanel_instagram'); ?></label>
                            <input type="text" id="instagram" name="instagram" class="form-control" value="<?php echo htmlspecialchars($web->instagram, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="whatsapp"><?php echo $this->lang->line('dash_gpanel_whatsapp'); ?></label>
                            <input type="text" id="whatsapp" name="whatsapp" class="form-control" value="<?php echo htmlspecialchars($web->whatsapp, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                </div>
            </section>

            <section class="wco-panel wco-basic-panel">
                <div class="wco-panel__head">
                    <h3>Public Content Blocks</h3>
                    <p>Text blocks used by the website footer, about, contact, and schedule areas</p>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group label-floating">
                            <label class="control-label" for="churchtime"><?php echo $this->lang->line('dash_gpanel_webchurchtime'); ?></label>
                            <textarea id="churchtime" name="churchtime" class="form-control" rows="4"><?php echo $web->churchtime; ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group label-floating">
                            <label class="control-label" for="about"><?php echo $this->lang->line('dash_gpanel_webaboutus'); ?></label>
                            <textarea id="about" name="about" class="form-control" rows="4"><?php echo $web->about; ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group label-floating">
                            <label class="control-label" for="contact"><?php echo $this->lang->line('dash_gpanel_webcontact'); ?></label>
                            <textarea id="contact" name="contact" class="form-control" rows="4"><?php echo $web->contact; ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group label-floating">
                            <label class="control-label" for="address"><?php echo $this->lang->line('dash_gpanel_address'); ?></label>
                            <textarea id="address" name="address" class="form-control" rows="4"><?php echo $web->address; ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group label-floating">
                            <label class="control-label" for="copyright"><?php echo $this->lang->line('dash_gpanel_webcopyright'); ?></label>
                            <textarea id="copyright" name="copyright" class="form-control"><?php echo $web->copyright; ?></textarea>
                        </div>
                    </div>
                </div>
            </section>

            <div class="wco-form-actions">
                <button id="webBasicSubmit" type="submit" class="btn btn-primary">
                    <i class="material-icons">backup</i> <?php echo $this->lang->line('dash_gpanel_update_now'); ?>
                </button>
            </div>
        </form>
        <?php endforeach; ?>

    </div>
</div>
