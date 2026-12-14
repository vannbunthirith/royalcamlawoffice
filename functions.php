<?php
if (!defined('ABSPATH')) { exit; }
function royal_cambode_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height'=>120,'width'=>120,'flex-height'=>true,'flex-width'=>true));
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    register_nav_menus(array('primary'=>__('Primary Menu','royal-cambode')));
}
add_action('after_setup_theme','royal_cambode_setup');
function royal_cambode_assets() {
    wp_enqueue_style('royal-cambode-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_script('royal-cambode-menu', get_template_directory_uri().'/assets/menu.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts','royal_cambode_assets');
function royal_cambode_services() {
 return array(
  array('Criminal Matters','Assistance with police clearance and criminal record applications through the Ministry of Justice, and representation or defence at Cambodian courts and police stations.'),
  array('Civil and Family Matters','Routine civil and family matters, marriage and marriage registration between a foreign national and a Khmer national, divorce, child custody, wills, donations, probate, estate administration, international adoption and related litigation.'),
  array('Civil Aviation','Applications for Air Operation Certificates and related approvals; negotiation and preparation of aircraft lease, charter, overhaul and maintenance agreements; regulatory compliance and communication with the State Secretariat of Civil Aviation.'),
  array('Commercial Matters','Start-up advice, company and SME establishment, licensing and business permits.'),
  array('Alternative Dispute Resolution','Legal assistance and representation before the National Authority for Alternative Dispute Resolution (NADR).'),
  array('Labor Matters','Employment contracts, local labor-law compliance including work permits, employment cards and enterprise registration, and individual or collective labor disputes.'),
  array('Immigration, Naturalization and Residence Permits','Advice on immigration, naturalization and residence permits, including exit visas, asylum requests and expulsion procedures involving the General Department of Immigration or court proceedings.'),
  array('Real Estate Matters','Due diligence, sale and acquisition, lease matters and registration of encumbrances.'),
  array('Insurance','Assistance with life, general and micro-insurance license applications and other approvals, regulatory compliance and reporting, insurance claims, negotiation and settlement, and matters under the jurisdiction of the Insurance Regulator of Cambodia.'),
  array('Intellectual Property, M&A, Anti-trust and Consumer Protection','Trademark registration and local watch, counterfeit assistance and patent registration. The profile states that the attorney-at-law is an accredited trademark agent of the Ministry of Commerce, license No. 072/25/14, and describes work on the tainted baby milk powder case in Cambodia.'),
  array('NGO and Association Matters','Assistance with NGO or association registration and local law compliance.'),
  array('High-level Courtesy Calls with Authorities','Assistance in requesting high-level courtesy calls with relevant regulatory authorities, drawing on the office’s experience and cooperation with regulatory institutions.'),
  array('Locating Missing Family Members','Assistance in finding, locating or liaising with missing family members or relatives in Cambodia.'),
  array('Translation, Interpretation and Document Legalization','Translation and interpretation from Khmer to English and other languages, including Arabic, Chinese, French, German, Italian, Russian and Spanish, as well as assistance with document legalization at the Ministry of Foreign Affairs and International Cooperation.')
 );
}
