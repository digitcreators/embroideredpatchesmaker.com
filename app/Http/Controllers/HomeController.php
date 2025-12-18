<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){

        return view('index');
    }
    public function free_instant(){
        
        return view('free-instant-quote');
    }
     
        public function reviews(){

        return view('reviews');
    }
//digitizing
public function iron_patches() {
    return view('iron-patches');
}

public function custom_hat_patches() {
    return view('custom-hat-patches');
}

public function pvc_patches() {
    return view('PVC-patches');
}

public function military_patches() {
    return view('military-patches');
}

public function uniform_patches() {
    return view('uniform-patches');
}

public function name_patches() {
    return view('name-patches');
}

public function jacket_patches() {
    return view('jacket-patches');
}

public function logo_patches() {
    return view('logo-patches');
}

public function velcro_patches() {
    return view('velcro-patches');
}

public function morale_patches() {
    return view('morale-patches');
}

public function police_patches() {
    return view('police-patches');
}

public function soccer_patches() {
    return view('soccer-patches');
}

public function motorcycle_patches() {
    return view('motorcycle-patches');
}

public function fire_department_patches() {
    return view('fire-department-patches');
}

public function business_patches() {
    return view('business-patches');
}

public function vector_art() {
    return view('vector-art');
}
//digitizing

public function logo_digitizing() {
    return view('digitizing.logo-digitizing');
}

public function cap_digitizing() {
    return view('digitizing.cap-digitizing');
}

public function puff_digitizing() {
    return view('digitizing.puff-digitizing');
}

public function chenille_digitizing() {
    return view('digitizing.chenille-digitizing');
}

public function applique_digitizing() {
    return view('digitizing.applique-digitizing');
}

public function jacket_back_digitizing() {
    return view('digitizing.jacket-back-digitizing');
}

public function vector_artwork_conversion() {
    return view('digitizing.vector-artwork-conversion');
}

public function tshirt_embroidery_digitizing() {
    return view('digitizing.tshirt-embroidery-digitizing');
}

public function sleeve_digitizing() {
    return view('digitizing.sleeve-digitizing');
}
//labels

public function clothing_labels() {
    return view('labels.clothing-labels');
}

public function woven_labels() {
    return view('labels.woven-labels');
}

public function woven_cotton_labels() {
    return view('labels.woven-cotton-labels');
}

public function satin_woven_labels() {
    return view('labels.satin-woven-labels');
}

public function printed_satin_labels() {
    return view('labels.printed-satin-labels');
}

public function screen_printed_labels() {
    return view('labels.screen-printed-labels');
}

public function cotton_labels() {
    return view('labels.cotton-labels');
}

public function dye_sublimation_labels() {
    return view('labels.dye-sublimation-labels');
}

public function tyvek_labels() {
    return view('labels.tyvek-labels');
}

public function tpu_labels() {
    return view('labels.tpu-labels');
}

public function heat_transfer_labels() {
    return view('labels.heat-transfer-labels');
}

public function woven_ribbon() {
    return view('labels.woven-ribbon');
}

public function stock_woven_labels() {
    return view('labels.stock-woven-labels');
}

public function raised_silicone_labels() {
    return view('labels.raised-silicone-labels');
}
//hangtags

public function cardstock_hang_tags() {
    return view('hang-tags.cardstock-hang-tags');
}

public function exclusive_hang_tags() {
    return view('hang-tags.exclusive-hang-tags');
}

public function hang_tag_string() {
    return view('hang-tags.hang-tag-string');
}

//pins

public function hard_enamel_pins() {
    return view('pins.hard-enamel-pins');
}

public function soft_enamel_pins() {
    return view('pins.soft-enamel-pins');
}

public function die_struck_pins() {
    return view('pins.die-struck-pins');
}

public function printed_metal_pins() {
    return view('pins.printed-metal-pins');
}

public function safety_pins() {
    return view('pins.safety-pins');
}

    
    public function samples(){
        
        return view('samples');
    }
     public function sitemap(){
        
        return view('sitemap');
    }
    public function about_us(){
        
        return view('about-us');
    }
     public function return_and_exchange(){
        
        return view('return-and-exchange');
    }
     public function refund(){
        
        return view('refund-policy');
    }
     public function terms_and_condition(){
        
        return view('terms-and-condition');
    }
     public function privacy_policy(){
        
        return view('privacy-policy');
    }
     public function order_cancellation(){
        
        return view('order-cancellation');
    }

     public function contact_us(){
        
        return view('contact-us');
    }
}
