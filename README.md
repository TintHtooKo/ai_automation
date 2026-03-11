# 🚀 AI Chat Integration with Serp and Groq Cloud 
This project has been upgraded from legacy AI models to the Groq Cloud API and SERP API. This transition provides ultra-fast inference speeds and high-quality responses for both general inquiries, real-time web searching, and structured data extraction.

# 🛠️ Key Enhancements
High-Performance Model: Switched to llama-3.3-70b-versatile for near-instant response times.

Real-Time Web Access: Integrated SerpApi to allow the AI to search Google and provide up-to-date information on any topic.

Structured Data Extraction: Utilizes Groq’s JSON Mode to extract booking details, customer names, and contact info directly from natural language.

Custom Knowledge Base: The system is pre-conditioned with deep expertise regarding Ramzin Group (Dubai), including its subsidiaries like Real Estate, Tax Consultancy, and Luxury Transport.

# ⚙️ Configuration & Setup
## 1. API Credentials
Obtain your API Keys from the respective consoles and add them to your Laravel .env file:

Groq Cloud Console: ```https://console.groq.com/keys```
SerpApi Dashboard: ```https://serpapi.com/dashboard```

Code snippet
```GROQ_API_KEY=your_groq_api_key_here
SERP_API_KEY=your_serpapi_key_here
```