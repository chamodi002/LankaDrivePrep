from flask import Flask, request, jsonify
from flask_cors import CORS
from openai import OpenAI

app = Flask(__name__)
CORS(app)  # Allow frontend requests

# 🔑 Replace with your own API key
client = OpenAI(api_key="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")

@app.route("/chat", methods=["POST"])
def chat():
    data = request.get_json()
    user_message = data.get("message", "")

    if not user_message:
        return jsonify({"reply": "Please type something."})

    try:
        completion = client.chat.completions.create(
            model="gpt-4o-mini",   # Fast & affordable
            messages=[
                {"role": "system", "content": "You are a helpful assistant chatbot for an e-commerce website."},
                {"role": "user", "content": user_message}
            ]
        )
        reply = completion.choices[0].message.content
        return jsonify({"reply": reply})
    except Exception as e:
        return jsonify({"reply": f"Error: {str(e)}"})

if __name__ == "_main_":
    app.run(host="0.0.0.0", port=5001, debug=True)