import os
import google.generativeai as genai
from flask import Flask, request, jsonify
from flask_cors import CORS
from dotenv import load_dotenv

# Load environment variables from .env file
load_dotenv()

# Configure the Gemini API with your API key
API_KEY = os.getenv("GEMINI_API_KEY")
if not API_KEY:
    raise ValueError("GEMINI_API_KEY not found in environment variables.")
genai.configure(api_key=API_KEY)

# Initialize the Gemini model
model = genai.GenerativeModel('gemini-1.5-flash')

app = Flask(__name__)
# Enable CORS for your front-end
CORS(app)

@app.route('/chat', methods=['POST'])
def chat():
    data = request.get_json()
    user_message = data.get('message')
    
    if not user_message:
        return jsonify({"reply": "No message received."}), 400
    
    try:
        # Generate a response using the Gemini model
        response = model.generate_content(user_message)
        bot_reply = response.text
        
        return jsonify({"reply": bot_reply})
    except Exception as e:
        print(f"Error: {e}")
        return jsonify({"reply": "Sorry, something went wrong. Please try again."}), 500

if __name__ == '__main__':
    # Run the server on port 5001, matching your front-end code
    app.run(port=5001, debug=True)