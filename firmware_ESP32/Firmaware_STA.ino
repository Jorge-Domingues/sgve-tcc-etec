#include <WiFiManager.h> // https://github.com/tzapu/WiFiManager
#include <HTTPClient.h>
#include <ArduinoJson.h>

// =============================================
// CONFIGURAÇÕES — altere aqui antes de gravar
// =============================================
const char* SERVER_IP  = "192.168.0.10";   // IP do servidor na rede local
const int   SERVER_PORT = 8080;             // Porta do servidor
const char* API_TOKEN  = "seu_token_secreto_aqui"; // Token de autenticação
// =============================================

int portas[27];   
int totalPortas = 0;

void setup() {
  Serial.begin(115200);

  WiFiManager wm;
  bool res = wm.autoConnect("SGVE","12345678"); // password protected AP

  if(!res) {
    Serial.println("Falha na conexão Wi-Fi");
    return;
  } 
  Serial.println("Conectado ao Wi-Fi!");

  // Ler portas do servidor
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    String urlPortas = String("http://") + SERVER_IP + ":" + SERVER_PORT + "/API/endpoint-arduino-envio.php";
    http.begin(urlPortas);
    http.addHeader("X-API-KEY", API_TOKEN);
    int httpCode = http.GET();

    if(httpCode == 200) {
      StaticJsonDocument<1024> doc;
      DeserializationError error = deserializeJson(doc, http.getString());
      if (error) {
        Serial.println("Erro ao decodificar JSON das portas");
      } else {
        JsonArray array = doc.as<JsonArray>();
        totalPortas = 0;
        for (JsonObject obj : array) {
          if (totalPortas < 27) {
            portas[totalPortas] = obj["Porta"];
            totalPortas++;
          }
        }

        // Configura pinos
        for (int i = 0; i < totalPortas; i++) {
          Serial.print("Porta: ");
          Serial.println(portas[i]);
          pinMode(portas[i], INPUT);
        }
      }
    } else {
      Serial.println("Erro HTTP ao buscar portas");
    }
    http.end();
  }
}

void enviarStatus() {
  if (WiFi.status() != WL_CONNECTED) return;

  HTTPClient http;
  String urlStatus = String("http://") + SERVER_IP + ":" + SERVER_PORT + "/API/api-receber.php";
  http.begin(urlStatus);
  http.addHeader("Content-Type", "application/json");
  http.addHeader("X-API-KEY", API_TOKEN);

  StaticJsonDocument<512> doc;
  JsonArray gpios = doc.to<JsonArray>();

  for (int i = 0; i < totalPortas; i++) {
    JsonObject item = gpios.createNestedObject();
    item["GPIO"] = portas[i];
    item["Status"] = digitalRead(portas[i]) == 1 ? 0 : 1;
  }

  String payload;
  serializeJson(doc, payload);

  int httpCode = http.POST(payload);

  if (httpCode > 0) {
    Serial.print("HTTP Response Code: ");
    Serial.println(httpCode);
    String response = http.getString();   // pega o JSON do PHP
    Serial.println("Resposta do servidor:");
    Serial.println(response);
  } else {
    Serial.println("Falha no POST");
  }

  http.end();
}

void loop() { 
  enviarStatus();
  delay(500);
}
