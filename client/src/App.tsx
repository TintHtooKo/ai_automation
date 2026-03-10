import  { useState } from 'react';
import api from './api/api';

export default function App() {
    const [prompt, setPrompt] = useState('');
    const [answer, setAnswer] = useState('');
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
                <textarea
                    className="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                    rows={4}
                    value={prompt}
                    onChange={(e) => setPrompt(e.target.value)}
                    placeholder="ဒီမှာ မေးခွန်းရေးပါ..."
                ></textarea>
                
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
                    <div className="mt-2 text-black">{answer}</div>
                </div>
            )}
        </div>
    );
}