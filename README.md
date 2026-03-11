
🚀 AI Chat Integration with Groq Cloud (Llama 3.3)
This project has been upgraded from legacy AI models to the Groq Cloud API, leveraging the Llama 3.3 70B model. This transition provides ultra-fast inference speeds and high-quality responses for both general inquiries and structured data extraction.

#🛠️ Key Enhancements
High-Performance Model: Switched to llama-3.3-70b-versatile for near-instant response times.

Structured Data Extraction: Utilizes Groq’s JSON Mode to extract booking details, customer names, and contact info directly from natural language.

Custom Knowledge Base: The system is pre-conditioned with deep expertise regarding Ramzin Group (Dubai), including its subsidiaries like Real Estate, Tax Consultancy, and Luxury Transport.

#⚙️ Configuration & Setup
##1. API Credentials
Obtain your API Key from the Groq Cloud Console.
```https://console.groq.com/keys```

Add the key to your Laravel .env file:

Code snippet
```
GROQ_API_KEY=your_actual_api_key_here
```

##2. Laravel Service Configuration
In config/services.php, ensure the following block is present:

PHP
```
'groq' => [
    'key' => env('GROQ_API_KEY'),
],
```
💻 Technical Implementation
Backend (Laravel/PHP)
The backend sends a structured systemInstruction to guide the AI to act as a Corporate Ambassador while enforcing a strict JSON output format.

Strict JSON Enforcement: The ```response_format: { "type": "json_object" }``` parameter is used to ensure the AI returns data that the frontend can parse reliably.

Temperature Tuning: Set to 0.7 for balanced creativity in chat, or 0.1 when high precision in data extraction is required.