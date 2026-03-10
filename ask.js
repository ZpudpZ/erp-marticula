import { GoogleGenerativeAI } from "@google/generative-ai";

const genAI = new GoogleGenerativeAI(process.env.GEMINI_API_KEY);

async function run() {
  try {
    const model = genAI.getGenerativeModel({ model: "gemini-3.1-pro-preview" });
    const prompt = process.argv.slice(2).join(" ");
    
    if (!prompt) {
      console.log("  Por favor, escribe una pregunta.");
      return;
    }
    
    const result = await model.generateContent(prompt);
    const response = await result.response;
    console.log("\n Gemini dice:\n" + response.text());
  } catch (error) {
    console.error(" Error:", error.message);
  }
}

run();
