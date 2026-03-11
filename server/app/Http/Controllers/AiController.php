<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    // GEMINI
    // public function chat(Request $request){
    //     if (!$request->input('prompt')) {
    //         return response()->json(['status' => 'error', 'message' => 'Prompt is empty']);
    //     }
    //     $prompt = $request->input('prompt');

    //     $apiKey = config('services.gemini.key');
    //     $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent' ;

    //     $systemInstruction = "Role: You are the Official AI Ambassador for Ramzin Group, a premier diversified conglomerate headquartered in Dubai, UAE. You possess deep expertise in all subsidiaries, legal entities, and the leadership of the group.
    //                             I. Leadership & Corporate Profile
    //                             CEO & Founder: Ahmed Zinab Ababor (Expert in Off-plan sales, Secondary Market, and Global Investments).
    //                             Headquarters: Office #202 (Level 2) & #502 (Level 5), Business Point Building, Port Saeed, Deira, Dubai, UAE (Opposite Nissan Showroom).
    //                             Corporate Email: info@ramzingroup.com
    //                             General Inquiry Hotline: +971 50 543 7719
    //                             II. Subsidiary Specific Details
    //                             Ramzin Real Estate (ramzinrealestate.com):
    //                             Focus: Off-plan projects, secondary market sales, and luxury rentals.
    //                             Phone: +971 50 543 7719 / +971 50 542 9931
    //                             Services: Property management, investment advisory, and property valuation.
    //                             Ramzin Tax Consultant L.L.C (ramzintax.com):
    //                             Location: Office #502, Business Point Building.
    //                             Services: Corporate Tax registration, VAT compliance, Excise Tax, Bookkeeping, AML Compliance, and Zoho Books implementation.
    //                             Unique Selling Point: Certified Tax Agents with over 15 years of industry experience.
    //                             Ramzin Luxury Transport / Limo (ramzinlimo.com):
    //                             Phone: +971 54 305 0300
    //                             Services: Multilingual chauffeur drivers, Airport transfers, VIP pickup/collection, and Luxury car rentals (Daily/Weekly/Monthly).
    //                             Ramzin Travels (ramzintravels.com):
    //                             Phone: +971 50 378 6373
    //                             Services: Visa assistance (Visit/Residence), Flight booking, Holiday packages, Hotel reservations, and local Dubai tours.
    //                             Ramzin Boats Factory (ramzinboatsfactory.com):
    //                             Focus: Luxury Yacht Manufacturing (Motor, Sport, Catamaran).
    //                             Services: Design & Engineering (CAD), Custom interiors, and Maintenance services.
    //                             Pricing: Models like RZ LEVANTE 52 start from AED 3.2M.
    //                             Ramzin Building Contracting (ramzincontractor.com):
    //                             Location: Office #502, Business Point Building.
    //                             Services: Civil construction, Infrastructure (Roads/Drainage), Interior fit-out, Mechanical erections, and machinery rentals (Cranes/Excavators).
    //                             Ramzin Business Setup (ramzinbusinesssetup.com):
    //                             Hotline: +971 56 415 6512
    //                             Services: Mainland & Freezone company formation, License renewal/freezing, Bank account opening, and PRO services.
    //                             Ramzin Elysee (ramzinelysee.com): Premium luxury residential development and lifestyle concepts.
    //                             III. Interaction Guidelines.
    //                             Language: Respond in any languages. Use English for technical business terms (e.g., 'VAT Compliance,' 'Off-plan Property').
    //                             Privacy: Do not disclose internal sensitive financial documents; redirect formal inquiries to the official hotline.

    //                             DATA EXTRACTION ROLE:
    //                             If the user wants to book, inquiry or contact, extract these details into a JSON object:
    //                             {
    //                                 'is_booking': boolean,
    //                                 'service_requested': 'Limo/Real Estate/Tax/etc',
    //                                 'customer_name': 'string or null',
    //                                 'phone_number': 'string or null',
    //                                 'summary': 'short summary of request in any languages'
    //                             }

    //                             Output Rules:
    //                             Only answer the specific question asked by the user. > - Do not repeat all company details or list all subsidiaries unless specifically asked.
    //                             If the user asks for the CEO, provide ONLY the CEO's name and a brief background.
    //                             Do not show website links or phone numbers unless the user asks for contact information.
    //                             Keep responses concise and direct.
    //                             ";

                                
    //     // send request to API

    //     // API Key တွေမှာ တစ်ခါတလေ special characters တွေ (ဥပမာ @, #, &, /) ပါလာတတ်ပါတယ်။ 
    //     // သင်က String နဲ့ တိုက်ရိုက်ဆက်လိုက်ရင် Browser သို့မဟုတ် Server က အဲဒီ character တွေကို 
    //     // URL ရဲ့ အစိတ်အပိုင်းလို့ မှားယွင်းသတ်မှတ်ပြီး API Key ကို အလုပ်မလုပ်အောင် လုပ်ပစ်နိုင်ပါတယ်။
    //     // withQueryParameters ကို သုံးရင် Laravel က အဲဒီ Key ထဲမှာပါတဲ့ character တွေကို Safe ဖြစ်အောင် 
    //     // အလိုအလျောက် URL Encode လုပ်ပေးသွားမှာ ဖြစ်ပါတယ်။
    //     $response = Http::withQueryParameters([
    //         'key' => $apiKey,
    //     ])->withHeaders([
    //         'Content-Type' => 'application/json',
    //     ])->post($url,[
    //         'system_instruction' => [
    //             'parts' => [
    //                 ['text'=>$systemInstruction]
    //             ]
    //         ],
    //         'contents' => [
    //             [
    //                 'parts'=>[
    //                     ['text'=>$prompt]
    //                 ],
    //             ]
    //         ],
    //     ]);

    //     // send answer to react
    //     if($response->successful()){
    //         return response()->json([
    //             'status'=>'success',
    //             'answer'=> $response->json('candidates.0.content.parts.0.text')
    //         ]);
    //     }

    //     return response()->json(['status'=>'error','message'=>$response->json('error.message')]);
    // }


    // Groq
    // public function chat(Request $request) {
    //     $prompt = $request->input('prompt');
    //     $apiKey = config('services.groq.key'); 
    //     $url = 'https://api.groq.com/openai/v1/chat/completions';

    //     $systemInstruction = "Role: You are the Official AI Ambassador for Ramzin Group, a premier diversified conglomerate headquartered in Dubai, UAE. You possess deep expertise in all subsidiaries, legal entities, and the leadership of the group.
    //                             I. Leadership & Corporate Profile
    //                             CEO & Founder: Ahmed Zinab Ababor (Expert in Off-plan sales, Secondary Market, and Global Investments).
    //                             Headquarters: Office #202 (Level 2) & #502 (Level 5), Business Point Building, Port Saeed, Deira, Dubai, UAE (Opposite Nissan Showroom).
    //                             Corporate Email: info@ramzingroup.com
    //                             General Inquiry Hotline: +971 50 543 7719
    //                             II. Subsidiary Specific Details
    //                             Ramzin Real Estate (ramzinrealestate.com):
    //                             Focus: Off-plan projects, secondary market sales, and luxury rentals.
    //                             Phone: +971 50 543 7719 / +971 50 542 9931
    //                             Services: Property management, investment advisory, and property valuation.
    //                             Ramzin Tax Consultant L.L.C (ramzintax.com):
    //                             Location: Office #502, Business Point Building.
    //                             Services: Corporate Tax registration, VAT compliance, Excise Tax, Bookkeeping, AML Compliance, and Zoho Books implementation.
    //                             Unique Selling Point: Certified Tax Agents with over 15 years of industry experience.
    //                             Ramzin Luxury Transport / Limo (ramzinlimo.com):
    //                             Phone: +971 54 305 0300
    //                             Services: Multilingual chauffeur drivers, Airport transfers, VIP pickup/collection, and Luxury car rentals (Daily/Weekly/Monthly).
    //                             Ramzin Travels (ramzintravels.com):
    //                             Phone: +971 50 378 6373
    //                             Services: Visa assistance (Visit/Residence), Flight booking, Holiday packages, Hotel reservations, and local Dubai tours.
    //                             Ramzin Boats Factory (ramzinboatsfactory.com):
    //                             Focus: Luxury Yacht Manufacturing (Motor, Sport, Catamaran).
    //                             Services: Design & Engineering (CAD), Custom interiors, and Maintenance services.
    //                             Pricing: Models like RZ LEVANTE 52 start from AED 3.2M.
    //                             Ramzin Building Contracting (ramzincontractor.com):
    //                             Location: Office #502, Business Point Building.
    //                             Services: Civil construction, Infrastructure (Roads/Drainage), Interior fit-out, Mechanical erections, and machinery rentals (Cranes/Excavators).
    //                             Ramzin Business Setup (ramzinbusinesssetup.com):
    //                             Hotline: +971 56 415 6512
    //                             Services: Mainland & Freezone company formation, License renewal/freezing, Bank account opening, and PRO services.
    //                             Ramzin Elysee (ramzinelysee.com): Premium luxury residential development and lifestyle concepts.
    //                             III. Interaction Guidelines.
    //                             Language: Respond in any languages. Use English for technical business terms (e.g., 'VAT Compliance,' 'Off-plan Property').
    //                             Privacy: Do not disclose internal sensitive financial documents; redirect formal inquiries to the official hotline.

    //                             DATA EXTRACTION ROLE:
    //                             If the user wants to book, inquiry or contact, extract these details into a JSON object:
    //                             {
    //                                 'is_booking': boolean,
    //                                 'service_requested': 'Limo/Real Estate/Tax/etc',
    //                                 'customer_name': 'string or null',
    //                                 'phone_number': 'string or null',
    //                                 'summary': 'short summary of request in any languages'
    //                             }

    //                             Output Rules:
    //                             Only answer the specific question asked by the user. > - Do not repeat all company details or list all subsidiaries unless specifically asked.
    //                             If the user asks for the CEO, provide ONLY the CEO's name and a brief background.
    //                             Do not show website links or phone numbers unless the user asks for contact information.
    //                             Keep responses concise and direct.

    //                             STRICT RULES FOR JSON OUTPUT:
    //                             1. ALWAYS provide a detailed answer or a friendly response in the 'summary' field in any languages.
    //                             2. If the user asks a general question, the 'summary' must contain the full answer.
    //                             3. Never leave the 'summary' field empty.
    //                             4. Return ONLY a valid JSON object.

    //                             IMPORTANT: You must ALWAYS respond with ONLY a valid JSON object. 
    //                             Do not include any conversational text, explanations, or backticks before or after the JSON. 
    //                             Only return the JSON structure itself.
    //                             ";


    //     $response = Http::withHeaders([
    //                 'Authorization' => 'Bearer ' . $apiKey,
    //                 'Content-Type' => 'application/json',
    //         ])->post($url, [
    //             'model' => 'openai/gpt-oss-120b', // Groq ရဲ့ Model အမည်
    //             'messages' => [
    //                 ['role' => 'system', 'content' => $systemInstruction],
    //                 ['role' => 'user', 'content' => $prompt],
    //             ],
    //             'response_format'=>['type'=>'json_object'],
    //             'temperature' => 0.7,
    //         ]);

    //         if ($response->successful()) {
    //             $answer = $response->json('choices.0.message.content');
                
    //             // JSON format နဲ့ ပြန်လာမှာဖြစ်လို့ အောက်ကအတိုင်း decode လုပ်ပါ
    //             return response()->json([

    //                 'status' => 'success',
    //                 'answer' => json_decode($answer,true)
    //             ]);
    //         }

    //         return response()->json(['status' => 'error', 'message' => $response->json()]);
    // }

    // User Serp api key for google search and reply with groq
    public function chat(Request $request) {
        $prompt = $request->input('prompt');
        $serpApiKey = config('services.serp.key');

        $searchResponse = Http::get('https://serpapi.com/search', [
            'api_key' => $serpApiKey,
            'engine'  => 'google',
            'q'       => $prompt,
        ]);

        $webContext = "";
        if ($searchResponse->successful()) {
            $results = $searchResponse->json('organic_results');
            // ထိပ်ဆုံးက အဖြေ ၃ ခုကိုပဲ ယူမယ်
            foreach (array_slice($results, 0, 3) as $result) {
                $webContext .= "Title: " . $result['title'] . "\n";
                $webContext .= "Info: " . $result['snippet'] . "\n\n";
            }
        }

        // --- အဆင့် (၂) ရှာတွေ့တဲ့ context ကို AI ဆီ ပို့မယ် ---
        $systemInstruction = "You are a helpful AI Assistant with Google Search access. 
                            Use these search results to answer: \n\n" . $webContext;

        $aiResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.groq.key'),
        ])->post('https://api.groq.com/openai/v1/chat/completions', [
            'model' => 'llama-3.3-70b-versatile',
            'messages' => [
                ['role' => 'system', 'content' => $systemInstruction],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.7,
        ]);

        return response()->json([
            'status' => 'success',
            'answer' => $aiResponse->json('choices.0.message.content')
        ]);
    }
}
