import  { useState } from 'react';
import api from './api/api';

export default function App() {
    const [prompt, setPrompt] = useState('');
    const [answer, setAnswer] = useState<any>('');
    const [isLoading, setIsLoading] = useState(false);

    const handleSubmit = async (e:any) => {
        e.preventDefault();
        if (!prompt) return;

        setIsLoading(true);
        setAnswer(''); // အဖြေဟောင်းကို ဖျက်မယ်

        try {
            let data = {'prompt': prompt};
            const response = await api.post('chat', data);
            setAnswer(response.data.answer);
            setPrompt('')
            console.log(response.data)
        } catch (error:any) {
            setAnswer("အမှားတစ်ခုခု ရှိနေပါသည်...");
            console.log(error.response)
        } finally {
            setIsLoading(false);
        }
    };

    return (
        <div className="max-w-2xl mx-auto p-6 bg-gray-700 shadow-lg rounded-xl mt-10">
            <h1 className="text-2xl font-bold mb-4">AI Chat Assistant</h1>
            
            <form onSubmit={handleSubmit} className=''>
                <input
                type='text'
                    className="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                    value={prompt}
                    onChange={(e) => setPrompt(e.target.value)}
                    placeholder="ဒီမှာ မေးခွန်းရေးပါ..."
                ></input>
                
                <button
                    type="submit"
                    className="mt-3 px-6 py-2 bg-blue-600 text-white rounded-lg disabled:bg-gray-400"
                    disabled={isLoading}
                >
                    {isLoading ? 'စဉ်းစားနေသည်...' : 'AI ကိုမေးပါ'}
                </button>
            </form>

            {answer && (
                <div className="mt-6 p-4 bg-gray-50 border-l-4 border-blue-500 rounded text-gray-800">
                    <p className="font-semibold">AI ရဲ့ အဖြေ:</p>
                    {/* for gemini */}
                    {/* <div className="mt-2 text-black">{answer}</div> */}

                    {/* for groq */}
                    <div className="mt-2 text-black">
                        {typeof answer === 'object' ? (answer.summary || answer.response || answer.message || JSON.stringify(answer)) : answer}
                    </div>

                    {answer.is_booking && (
                        <div className="bg-blue-50 p-3 rounded-lg border border-blue-100 text-sm">
                            <p className="font-semibold text-blue-800 border-b border-blue-200 mb-2">📋 Booking Details</p>
                            <p><strong>Name:</strong> {answer.customer_name || 'Not provided'}</p>
                            <p><strong>Phone:</strong> {answer.phone_number || 'Not provided'}</p>
                            <p><strong>Service:</strong> {answer.service_requested || 'Not specified'}</p>
                        </div>
                    )}
                </div>
            )}
        </div>
    );
}