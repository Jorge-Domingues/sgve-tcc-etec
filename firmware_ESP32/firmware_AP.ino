#include <WiFi.h>
#include <WebServer.h>
#include <DNSServer.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>

// Configurações do Access Point
const char* ssid = "SGVE_CONTROL";
const char* password = ""; // Sem senha para conexão fácil

// Instância do Servidor Web e DNS (Captive Portal)
WebServer server(80);
DNSServer dnsServer;
const byte DNS_PORT = 53;

// Variáveis de controle
String notebookIP = "";
bool ipCaptured = false;
int portas[27];
int totalPortas = 0;

// Configuração da UI (HTML/CSS)
const char INDEX_HTML[] PROGMEM = R"=====(
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGVE - Configuração ESP32</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #121212; color: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .card { background: #1e1e1e; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); text-align: center; border: 1px solid #333; max-width: 400px; width: 90%; }
        h1 { color: #4CAF50; margin-bottom: 0.5rem; }
        p { color: #bbb; line-height: 1.6; }
        .ip-badge { background: #4CAF50; color: #fff; padding: 0.5rem 1rem; border-radius: 5px; font-weight: bold; font-family: monospace; font-size: 1.2rem; display: inline-block; margin: 1rem 0; }
        .status { margin-top: 1rem; padding: 10px; border-radius: 5px; background: #2d2d2d; color: #4CAF50; border: 1px solid #4CAF50; font-size: 0.9rem; }
        .loader { border: 4px solid #333; border-top: 4px solid #4CAF50; border-radius: 50%; width: 30px; height: 30px; animation: spin 2s linear infinite; margin: 15px auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <div class="card">
        <h1>SGVE Conectado</h1>
        <p>O ESP32 detectou seu Notebook com sucesso!</p>
        <div class="ip-badge" id="userIP">CARREGANDO...</div>
        <p>A partir de agora, o ESP32 enviará os dados para este servidor na porta <b>8080</b>.</p>
        <div class="loader"></div>
        <div class="status">Sincronizando portas e iniciando monitoramento...</div>
    </div>
    <script>
        // Pega o IP que o servidor enviou via parâmetro ou detecta localmente
        fetch('/get-ip').then(r => r.text()).then(ip => {
            document.getElementById('userIP').innerText = ip;
        });
    </script>
</body>
</html>
)=====";

void handleRoot() {
  notebookIP = server.client().remoteIP().toString();
  ipCaptured = true;
  server.send(200, "text/html", INDEX_HTML);
  
  Serial.println(">>> Notebook Detectado: " + notebookIP);
  
  // Tenta buscar portas imediatamente
  buscarPortas();
}

void handleGetIP() {
  server.send(200, "text/plain", notebookIP);
}

void buscarPortas() {
  if (!ipCaptured) return;
  
  HTTPClient http;
  String url = "http://" + notebookIP + ":8080/API/endpoint-arduino-envio.php";
  
  Serial.println("Buscando portas em: " + url);
  http.begin(url);
  http.addHeader("X-API-KEY", "SGVE_SECRET_TOKEN_2024");
  int httpCode = http.GET();

  if(httpCode == 200) {
    String payload = http.getString();
    StaticJsonDocument<1024> doc;
    DeserializationError error = deserializeJson(doc, payload);
    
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
      
      // Configura os pinos
      for (int i = 0; i < totalPortas; i++) {
        pinMode(portas[i], INPUT); // Mantendo conforme original
        Serial.print("Porta configurada: ");
        Serial.println(portas[i]);
      }
      Serial.println(">>> Sincronização de portas concluída.");
    }
  } else {
    Serial.println("Erro HTTP (" + String(httpCode) + ") ao buscar portas.");
  }
  http.end();
}

void enviarStatus() {
  if (!ipCaptured || totalPortas == 0) return;

  HTTPClient http;
  String url = "http://" + notebookIP + ":8080/API/api-receber.php";
  http.begin(url);
  http.addHeader("Content-Type", "application/json");
  http.addHeader("X-API-KEY", "SGVE_SECRET_TOKEN_2024"); // Token de API 

  StaticJsonDocument<1024> doc;
  JsonArray gpios = doc.to<JsonArray>();

  for (int i = 0; i < totalPortas; i++) {
    JsonObject item = gpios.createNestedObject();
    item["GPIO"] = portas[i];
    // Mantendo a lógica de inversão do código original
    item["Status"] = digitalRead(portas[i]) == 1 ? 0 : 1;
  }

  String payload;
  serializeJson(doc, payload);

  int httpCode = http.POST(payload);
  
  if (httpCode > 0) {
    Serial.print("Status enviado. HTTP: ");
    Serial.println(httpCode);
  } else {
    Serial.print("Falha ao enviar status para ");
    Serial.println(url);
  }
  http.end();
}

void setup() {
  Serial.begin(115200);
  
  // Inicia o Access Point
  WiFi.softAP(ssid, password);
  IPAddress apIP(192, 168, 4, 1);
  WiFi.softAPConfig(apIP, apIP, IPAddress(255, 255, 255, 0));
  
  Serial.println("");
  Serial.print("Access Point: ");
  Serial.println(ssid);
  Serial.print("IP do ESP32: ");
  Serial.println(WiFi.softAPIP());

  // DNS Server para Captive Portal (redireciona tudo para o ESP32)
  dnsServer.start(DNS_PORT, "*", apIP);

  // Rotas do Servidor Web
  server.on("/", handleRoot);
  server.on("/get-ip", handleGetIP);
  server.on("/generate_204", handleRoot);  // Para Android
  server.on("/fwlink", handleRoot);        // Para Windows
  
  // Tratamento de erros (404 redireciona para root para o Captive Portal funcionar)
  server.onNotFound([]() {
    server.sendHeader("Location", "/", true);
    server.send(302, "text/plain", "");
  });

  server.begin();
  Serial.println("Servidor DNS e Web iniciados.");
}

void loop() {
  dnsServer.processNextRequest();
  server.handleClient();
  
  // Envia status a cada 1 segundo se o IP estiver capturado e tivermos portas
  static unsigned long lastUpdate = 0;
  if (ipCaptured && totalPortas > 0 && millis() - lastUpdate > 1000) {
    enviarStatus();
    lastUpdate = millis();
  }
}
