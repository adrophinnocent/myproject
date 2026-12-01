@extends('admin.layouts.app')

@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <h3 class="text-lg font-semibold text-gray-900 mb-6">General Settings</h3>

        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Site Logo (Header)</label>
            <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-6 bg-white mb-4">
                @if(\App\Models\Setting::get('logo'))
                    <img id="logo-preview" src="{{ asset('storage/' . \App\Models\Setting::get('logo')) }}" alt="Logo" class="h-16 mb-4 object-contain">
                @else
                    <img id="logo-preview" src="" class="hidden h-16 mb-4 object-contain">
                    <div id="logo-placeholder" class="text-2xl mb-2">🖼️</div>
                @endif
                <input type="hidden" name="logo" id="logo_path" value="{{ \App\Models\Setting::get('logo') }}">
                <div class="flex gap-3">
                    <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'logo_path', previewId: 'logo-preview'}}))" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-bold text-[10px] uppercase tracking-widest transition-all">Choose Library</button>
                    <input type="file" name="logo_upload" class="text-[10px] file:bg-gray-100 file:border-none file:px-3 file:py-1.5 file:rounded-md file:font-black file:uppercase">
                </div>
            </div>
        </div>

        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Favicon (Browser Icon)</label>
            <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-6 bg-white mb-4">
                @if(\App\Models\Setting::get('favicon'))
                    <img id="favicon-preview" src="{{ asset('storage/' . \App\Models\Setting::get('favicon')) }}" alt="Favicon" class="w-8 h-8 mb-4 object-contain">
                @else
                    <img id="favicon-preview" src="" class="hidden w-8 h-8 mb-4 object-contain">
                    <div id="favicon-placeholder" class="text-2xl mb-2">📑</div>
                @endif
                <input type="hidden" name="favicon" id="favicon_path" value="{{ \App\Models\Setting::get('favicon') }}">
                <div class="flex gap-3">
                    <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'favicon_path', previewId: 'favicon-preview'}}))" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-bold text-[10px] uppercase tracking-widest transition-all">Choose Library</button>
                    <input type="file" name="favicon_upload" class="text-[10px] file:bg-gray-100 file:border-none file:px-3 file:py-1.5 file:rounded-md file:font-black file:uppercase">
                </div>
            </div>
            <p class="text-[10px] text-gray-500 mt-1">Best size: 32x32 pixels. This icon appears on the browser tab.</p>
        </div>

        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Footer Logo</label>
            <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-6 bg-white mb-4">
                @if(\App\Models\Setting::get('footer_logo'))
                    <img id="footer-logo-preview" src="{{ asset('storage/' . \App\Models\Setting::get('footer_logo')) }}" alt="Footer Logo" class="h-12 mb-4 bg-[#0a0703] p-2 rounded object-contain">
                @else
                    <img id="footer-logo-preview" src="" class="hidden h-12 mb-4 bg-[#0a0703] p-2 rounded object-contain">
                    <div id="footer-logo-placeholder" class="text-2xl mb-2">🖼️</div>
                @endif
                <input type="hidden" name="footer_logo" id="footer_logo_path" value="{{ \App\Models\Setting::get('footer_logo') }}">
                <div class="flex gap-3">
                    <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'footer_logo_path', previewId: 'footer-logo-preview'}}))" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-bold text-[10px] uppercase tracking-widest transition-all">Choose Library</button>
                    <input type="file" name="footer_logo_upload" class="text-[10px] file:bg-gray-100 file:border-none file:px-3 file:py-1.5 file:rounded-md file:font-black file:uppercase">
                </div>
            </div>
            <p class="text-[10px] text-gray-500 mt-1">Recommended size: 512x512 pixels. This logo will appear on the dark footer.</p>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Site Name</label>
            <input type="text" name="site_name" value="{{ \App\Models\Setting::get('site_name', 'Twinasafaris') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Site Email</label>
            <input type="email" name="site_email" value="{{ \App\Models\Setting::publicEmail() }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Site Phone</label>
            <input type="text" name="site_phone" value="{{ \App\Models\Setting::get('site_phone', '+255 754 000 000') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">WhatsApp Number</label>
            <input type="text" name="whatsapp_number" value="{{ \App\Models\Setting::get('whatsapp_number', '+255 754 000 000') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
        </div>

        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Featured Image (About Us Section)</label>
            <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-6 bg-white mb-4">
                @if(\App\Models\Setting::get('featured_image'))
                    <img id="featured-preview" src="{{ asset('storage/' . \App\Models\Setting::get('featured_image')) }}" alt="Featured" class="h-32 mb-4 rounded-xl shadow-md object-cover">
                @else
                    <img id="featured-preview" src="" class="hidden h-32 mb-4 rounded-xl shadow-md object-cover">
                    <div id="featured-placeholder" class="text-2xl mb-2">📸</div>
                @endif
                <input type="hidden" name="featured_image" id="featured_image_path" value="{{ \App\Models\Setting::get('featured_image') }}">
                <div class="flex gap-3">
                    <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'featured_image_path', previewId: 'featured-preview'}}))" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-bold text-[10px] uppercase tracking-widest transition-all">Choose Library</button>
                    <input type="file" name="featured_image_upload" class="text-[10px] file:bg-gray-100 file:border-none file:px-3 file:py-1.5 file:rounded-md file:font-black file:uppercase">
                </div>
            </div>
        </div>

        <h3 class="text-lg font-semibold text-gray-900 mb-6 mt-8">Season Indicator Content</h3>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Good Season Description</label>
            <textarea name="season_good_text" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ \App\Models\Setting::get('season_good_text', 'June-October: Excellent wildlife viewing with long dry days.') }}</textarea>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Moderate Season Description</label>
            <textarea name="season_moderate_text" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ \App\Models\Setting::get('season_moderate_text', 'Jan-Feb & Nov-Dec: Green landscapes, fewer crowds, great value.') }}</textarea>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Low Season Description</label>
            <textarea name="season_low_text" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ \App\Models\Setting::get('season_low_text', 'March-May: Long rains, incredible birdwatching, amazing deals.') }}</textarea>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Travel Conditions Indicator</label>
            <select name="current_season" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                <option value="peak" {{ \App\Models\Setting::get('current_season', 'peak') === 'peak' ? 'selected' : '' }}>🟢 Peak Season — Steady Green</option>
                <option value="shoulder" {{ \App\Models\Setting::get('current_season', 'peak') === 'shoulder' ? 'selected' : '' }}>🟡 Green Season — Slow Yellow Flashing</option>
                <option value="low" {{ \App\Models\Setting::get('current_season', 'peak') === 'low' ? 'selected' : '' }}>🔴 Low Season — Fast Red Flashing</option>
            </select>
            <p class="text-xs text-gray-500 mt-2">If set, this will override the automatic season calculation based on the current month.</p>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Meta Description</label>
            <textarea name="meta_description" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ \App\Models\Setting::get('meta_description') }}</textarea>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
            <textarea name="address" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">{{ \App\Models\Setting::get('address') }}</textarea>
        </div>

        <h3 class="text-lg font-semibold text-gray-900 mb-6 mt-8">Page Banners</h3>

        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">About Us Page Banner</label>
            <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-6 bg-white mb-4">
                @if(\App\Models\Setting::get('about_banner'))
                    <img id="about-banner-preview" src="{{ asset('storage/' . \App\Models\Setting::get('about_banner')) }}" alt="About Banner" class="h-24 mb-4 rounded shadow-sm object-cover">
                @else
                    <img id="about-banner-preview" src="" class="hidden h-24 mb-4 rounded shadow-sm object-cover">
                    <div id="about-placeholder" class="text-2xl mb-2">🏔️</div>
                @endif
                <input type="hidden" name="about_banner" id="about_banner_path" value="{{ \App\Models\Setting::get('about_banner') }}">
                <div class="flex gap-3">
                    <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'about_banner_path', previewId: 'about-banner-preview'}}))" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-bold text-[10px] uppercase tracking-widest transition-all">Choose Library</button>
                    <input type="file" name="about_banner_upload" class="text-[10px] file:bg-gray-100 file:border-none file:px-3 file:py-1.5 file:rounded-md file:font-black file:uppercase">
                </div>
            </div>
        </div>

        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Gallery Page Banner</label>
            <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-6 bg-white mb-4">
                @if(\App\Models\Setting::get('gallery_banner'))
                    <img id="gallery-banner-preview" src="{{ asset('storage/' . \App\Models\Setting::get('gallery_banner')) }}" alt="Gallery Banner" class="h-24 mb-4 rounded shadow-sm object-cover">
                @else
                    <img id="gallery-banner-preview" src="" class="hidden h-24 mb-4 rounded shadow-sm object-cover">
                    <div id="gallery-placeholder" class="text-2xl mb-2">🖼️</div>
                @endif
                <input type="hidden" name="gallery_banner" id="gallery_banner_path" value="{{ \App\Models\Setting::get('gallery_banner') }}">
                <div class="flex gap-3">
                    <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'gallery_banner_path', previewId: 'gallery-banner-preview'}}))" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-bold text-[10px] uppercase tracking-widest transition-all">Choose Library</button>
                    <input type="file" name="gallery_banner_upload" class="text-[10px] file:bg-gray-100 file:border-none file:px-3 file:py-1.5 file:rounded-md file:font-black file:uppercase">
                </div>
            </div>
        </div>

        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Blog Page Banner</label>
            <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-6 bg-white mb-4">
                @if(\App\Models\Setting::get('blog_banner'))
                    <img id="blog-banner-preview" src="{{ asset('storage/' . \App\Models\Setting::get('blog_banner')) }}" alt="Blog Banner" class="h-24 mb-4 rounded shadow-sm object-cover">
                @else
                    <img id="blog-banner-preview" src="" class="hidden h-24 mb-4 rounded shadow-sm object-cover">
                    <div id="blog-placeholder" class="text-2xl mb-2">🖼️</div>
                @endif
                <input type="hidden" name="blog_banner" id="blog_banner_path" value="{{ \App\Models\Setting::get('blog_banner') }}">
                <div class="flex gap-3">
                    <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'blog_banner_path', previewId: 'blog-banner-preview'}}))" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-bold text-[10px] uppercase tracking-widest transition-all">Choose Library</button>
                    <input type="file" name="blog_banner_upload" class="text-[10px] file:bg-gray-100 file:border-none file:px-3 file:py-1.5 file:rounded-md file:font-black file:uppercase">
                </div>
            </div>
        </div>

        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Contact Page Banner</label>
            <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-6 bg-white mb-4">
                @if(\App\Models\Setting::get('contact_banner'))
                    <img id="contact-banner-preview" src="{{ asset('storage/' . \App\Models\Setting::get('contact_banner')) }}" alt="Contact Banner" class="h-24 mb-4 rounded shadow-sm object-cover">
                @else
                    <img id="contact-banner-preview" src="" class="hidden h-24 mb-4 rounded shadow-sm object-cover">
                    <div id="contact-placeholder" class="text-2xl mb-2">🖼️</div>
                @endif
                <input type="hidden" name="contact_banner" id="contact_banner_path" value="{{ \App\Models\Setting::get('contact_banner') }}">
                <div class="flex gap-3">
                    <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'contact_banner_path', previewId: 'contact-banner-preview'}}))" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-bold text-[10px] uppercase tracking-widest transition-all">Choose Library</button>
                    <input type="file" name="contact_banner_upload" class="text-[10px] file:bg-gray-100 file:border-none file:px-3 file:py-1.5 file:rounded-md file:font-black file:uppercase">
                </div>
            </div>
        </div>

        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Home Footer Banner</label>
            <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-6 bg-white mb-4">
                @if(\App\Models\Setting::get('home_footer_banner'))
                    <img id="footer-banner-preview" src="{{ asset('storage/' . \App\Models\Setting::get('home_footer_banner')) }}" alt="Footer Banner" class="h-24 mb-4 rounded shadow-sm object-cover">
                @else
                    <img id="footer-banner-preview" src="" class="hidden h-24 mb-4 rounded shadow-sm object-cover">
                    <div id="footer-banner-placeholder" class="text-2xl mb-2">🖼️</div>
                @endif
                <input type="hidden" name="home_footer_banner" id="home_footer_banner_path" value="{{ \App\Models\Setting::get('home_footer_banner') }}">
                <div class="flex gap-3">
                    <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'home_footer_banner_path', previewId: 'footer-banner-preview'}}))" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-bold text-[10px] uppercase tracking-widest transition-all">Choose Library</button>
                    <input type="file" name="home_footer_banner_upload" class="text-[10px] file:bg-gray-100 file:border-none file:px-3 file:py-1.5 file:rounded-md file:font-black file:uppercase">
                </div>
            </div>
        </div>

        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Mount Kilimanjaro Section Background</label>
            <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-6 bg-white mb-4">
                @if(\App\Models\Setting::get('kilimanjaro_home_bg'))
                    <img id="kili-bg-preview" src="{{ asset('storage/' . \App\Models\Setting::get('kilimanjaro_home_bg')) }}" alt="Kili BG" class="h-24 mb-4 rounded shadow-sm object-cover">
                @else
                    <img id="kili-bg-preview" src="" class="hidden h-24 mb-4 rounded shadow-sm object-cover">
                    <div id="kili-bg-placeholder" class="text-2xl mb-2">🏔️</div>
                @endif
                <input type="hidden" name="kilimanjaro_home_bg" id="kilimanjaro_home_bg_path" value="{{ \App\Models\Setting::get('kilimanjaro_home_bg') }}">
                <div class="flex gap-3">
                    <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'kilimanjaro_home_bg_path', previewId: 'kili-bg-preview'}}))" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-bold text-[10px] uppercase tracking-widest transition-all">Choose Library</button>
                    <input type="file" name="kilimanjaro_home_bg_upload" class="text-[10px] file:bg-gray-100 file:border-none file:px-3 file:py-1.5 file:rounded-md file:font-black file:uppercase">
                </div>
            </div>
        </div>

        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Safari Highlights & All Tours Header Image</label>
            <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-6 bg-white mb-4">
                @if(\App\Models\Setting::get('safari_highlights'))
                    <img id="highlights-img-preview" src="{{ asset('storage/' . \App\Models\Setting::get('safari_highlights')) }}" alt="Highlights" class="h-32 mb-4 rounded shadow-sm object-cover">
                @else
                    <img id="highlights-img-preview" src="" class="hidden h-32 mb-4 rounded shadow-sm object-cover">
                    <div id="highlights-img-placeholder" class="text-2xl mb-2">🖼️</div>
                @endif
                <input type="hidden" name="safari_highlights" id="safari_highlights_path" value="{{ \App\Models\Setting::get('safari_highlights') }}">
                <div class="flex gap-3">
                    <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-media-picker', {detail: {targetId: 'safari_highlights_path', previewId: 'highlights-img-preview'}}))" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-bold text-[10px] uppercase tracking-widest transition-all">Choose Library</button>
                    <input type="file" name="safari_highlights_upload" class="text-[10px] file:bg-gray-100 file:border-none file:px-3 file:py-1.5 file:rounded-md file:font-black file:uppercase">
                </div>
            </div>
        </div>

        <h3 class="text-lg font-semibold text-gray-900 mb-6 mt-8">Traveller Pricing Defaults</h3>

        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50 space-y-4">
            <p class="text-xs text-gray-500">
                These defaults apply to packages that inherit them. Each package can override the switches
                and edit its own group tiers and child age brackets on the package Pricing tab.
            </p>

            <label class="flex items-start gap-3 cursor-pointer">
                <input type="hidden" name="group_discount_enabled" value="0">
                <input type="checkbox" name="group_discount_enabled" value="1" class="mt-0.5 w-4 h-4 text-amber-600 rounded border-gray-300"
                       {{ \App\Models\Setting::get('group_discount_enabled', '1') ? 'checked' : '' }}>
                <span>
                    <span class="block text-sm font-semibold text-gray-800">Enable group discounts by default</span>
                    <span class="block text-xs text-gray-500">Applies the configured tiers automatically. Only paying travellers count toward the group size.</span>
                </span>
            </label>

            <label class="flex items-start gap-3 cursor-pointer">
                <input type="hidden" name="group_discount_combines_children" value="0">
                <input type="checkbox" name="group_discount_combines_children" value="1" class="mt-0.5 w-4 h-4 text-amber-600 rounded border-gray-300"
                       {{ \App\Models\Setting::get('group_discount_combines_children', '0') ? 'checked' : '' }}>
                <span>
                    <span class="block text-sm font-semibold text-gray-800">Combine group discounts with paid child subtotals</span>
                    <span class="block text-xs text-gray-500">When off, the group discount applies to the adult subtotal only. Free children are never discounted twice.</span>
                </span>
            </label>

            <label class="flex items-start gap-3 cursor-pointer">
                <input type="hidden" name="child_pricing_enabled" value="0">
                <input type="checkbox" name="child_pricing_enabled" value="1" class="mt-0.5 w-4 h-4 text-amber-600 rounded border-gray-300"
                       {{ \App\Models\Setting::get('child_pricing_enabled', '0') ? 'checked' : '' }}>
                <span>
                    <span class="block text-sm font-semibold text-gray-800">Enable child age pricing by default</span>
                    <span class="block text-xs text-gray-500">Off by default: a package without configured age brackets asks the guest to contact an administrator instead of guessing a child price.</span>
                </span>
            </label>
        </div>

        @php
            $globalGroupTiers = app(\App\Services\TravelerPricingService::class)->normalizeGroupTiers(\App\Models\Setting::get('group_discount_tiers'));
            if ($globalGroupTiers === []) {
                $globalGroupTiers = \App\Services\TravelerPricingService::DEFAULT_GROUP_TIERS;
            }
        @endphp

        <h3 class="text-lg font-semibold text-gray-900 mb-6 mt-8">Global Group Discount Tiers</h3>
        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50" x-data="{ tiers: @js($globalGroupTiers), addTier() { this.tiers.push({ min_travelers: '', max_travelers: '', discount_percent: '' }); }, removeTier(index) { this.tiers.splice(index, 1); } }">
            <p class="text-xs text-gray-500 mb-4">
                These tiers apply globally when a package does not override them. Leave the list empty to use the built-in defaults.
            </p>
            <div class="space-y-2">
                <template x-for="(tier, index) in tiers" :key="'global-tier-' + index">
                    <div class="grid grid-cols-2 sm:grid-cols-12 gap-2 items-end">
                        <div class="sm:col-span-3">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">Min travelers</label>
                            <input type="number" min="1" step="1" :name="'group_discount_tiers[' + index + '][min_travelers]'" x-model="tier.min_travelers" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">Max travelers</label>
                            <input type="number" min="1" step="1" placeholder="No limit" :name="'group_discount_tiers[' + index + '][max_travelers]'" x-model="tier.max_travelers" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">Discount %</label>
                            <input type="number" min="0" max="100" step="0.01" :name="'group_discount_tiers[' + index + '][discount_percent]'" x-model="tier.discount_percent" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div class="sm:col-span-3 pb-0.5">
                            <button type="button" @click="removeTier(index)" class="w-full px-3 py-2 rounded-lg border border-rose-300 text-rose-600 text-[10px] font-black uppercase tracking-wider hover:bg-rose-50">Remove</button>
                        </div>
                    </div>
                </template>
                <p x-show="tiers.length === 0" x-cloak class="text-[11px] text-gray-500 italic">No global tiers configured; built-in defaults apply.</p>
            </div>
            <button type="button" @click="addTier()" class="mt-3 px-3 py-2 rounded-lg border border-amber-400 text-amber-700 text-[10px] font-black uppercase tracking-wider hover:bg-amber-50">+ Add tier</button>
        </div>

        @php
            $globalChildBrackets = app(\App\Services\TravelerPricingService::class)->childAgeBrackets(null);
        @endphp

        <h3 class="text-lg font-semibold text-gray-900 mb-6 mt-8">Global Child Age Brackets</h3>
        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50" x-data="{ brackets: @js($globalChildBrackets), addBracket() { this.brackets.push({ min_age: 0, max_age: 11, pricing_type: 'fixed', value: 0 }); }, removeBracket(index) { this.brackets.splice(index, 1); } }">
            <p class="text-xs text-gray-500 mb-4">
                These age brackets and pricing methods apply globally when a tour package does not override them. Package-specific settings will take priority over these global defaults.
            </p>
            <div class="space-y-2">
                <template x-for="(bracket, index) in brackets" :key="'global-bracket-' + index">
                    <div class="grid grid-cols-2 sm:grid-cols-12 gap-2 items-end">
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">Min Age</label>
                            <input type="number" min="0" max="17" step="1" :name="'child_age_brackets[' + index + '][min_age]'" x-model="bracket.min_age" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">Max Age</label>
                            <input type="number" min="0" max="17" step="1" :name="'child_age_brackets[' + index + '][max_age]'" x-model="bracket.max_age" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">Pricing Method</label>
                            <select :name="'child_age_brackets[' + index + '][pricing_type]'" x-model="bracket.pricing_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-bold">
                                <option value="fixed">Fixed Price (USD)</option>
                                <option value="percentage">% of Adult Price</option>
                            </select>
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">Value ($ or %)</label>
                            <input type="number" min="0" step="0.01" :name="'child_age_brackets[' + index + '][value]'" x-model="bracket.value" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-bold text-amber-800">
                        </div>
                        <div class="sm:col-span-2 pb-0.5">
                            <button type="button" @click="removeBracket(index)" class="w-full px-3 py-2 rounded-lg border border-rose-300 text-rose-600 text-[10px] font-black uppercase tracking-wider hover:bg-rose-50">Remove</button>
                        </div>
                    </div>
                </template>
                <p x-show="brackets.length === 0" x-cloak class="text-[11px] text-gray-500 italic">No global child brackets configured; default global fallback applies.</p>
            </div>
            <button type="button" @click="addBracket()" class="mt-3 px-3 py-2 rounded-lg border border-amber-400 text-amber-700 text-[10px] font-black uppercase tracking-wider hover:bg-amber-50">+ Add Child Age Bracket</button>
        </div>

        <h3 class="text-lg font-semibold text-gray-900 mb-6 mt-8">Currency Exchange Rates</h3>

        <div class="mb-6 p-4 border border-gray-100 rounded-xl bg-gray-50">
            <p class="text-xs text-gray-500 mb-4">
                Tour prices are stored in USD. When a visitor switches currency on the website, prices are
                converted using these rates (units per 1 USD). Bookings are charged in the currency the
                visitor selected. Update these regularly to match current market rates.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach(['EUR' => 'Euro (€)', 'GBP' => 'British Pound (£)', 'TZS' => 'Tanzanian Shilling (TSh)', 'KES' => 'Kenyan Shilling (KSh)', 'UGX' => 'Ugandan Shilling (USh)'] as $code => $label)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ $label }}</label>
                        <input type="number" step="0.0001" min="0" name="currency_rate_{{ $code }}"
                               value="{{ \App\Models\Setting::get('currency_rate_'.$code, \App\Helpers\Currency::DEFAULT_RATES[$code]) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
                    </div>
                @endforeach
            </div>
        </div>

        <h3 class="text-lg font-semibold text-gray-900 mb-6 mt-8">Social Media</h3>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Facebook URL</label>
            <input type="url" name="facebook_url" value="{{ \App\Models\Setting::get('facebook_url') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Instagram URL</label>
            <input type="url" name="instagram_url" value="{{ \App\Models\Setting::get('instagram_url') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">TikTok URL</label>
            <input type="url" name="tiktok_url" value="{{ \App\Models\Setting::get('tiktok_url') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Google Maps Business Link</label>
            <input type="url" name="google_maps_url" value="{{ \App\Models\Setting::get('google_maps_url') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/50 focus:border-[#D4AF37]" placeholder="https://maps.app.goo.gl/...">
            <p class="text-xs text-gray-500 mt-1">This link allows customers to leave reviews and find your office location.</p>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-[#D4AF37] hover:bg-[#b8920d] text-[#1a1209] font-semibold px-6 py-2 rounded-lg transition-colors">Save Changes</button>
        </div>
    </form>
</div>
@endsection
