#include <ESP8266WiFi.h>
#include <ESP8266HTTPClient.h>
#include <SoftwareSerial.h>

// Konfigurasi WiFi
const char* ssid = "fh_8db6c8";
const char* password = "wlan724937";

// URL API di Laravel
const char* serverUrl = "http://192.168.1.3:8000/mqtt/publish"; // Ganti dengan IP Address komputer/server Laravel


// Pin untuk komunikasi serial dengan Arduino

#define arduinoTx D7
#define arduinoRx D6

// Objek komunikasi serial dengan Arduino
SoftwareSerial arduino(arduinoTx, arduinoRx);

// Variabel untuk menyimpan identitas sensor
int sensorIdentity = 6; // ID sensor

void setup() {
  Serial.begin(115200);
  arduino.begin(115200);

  // Koneksi ke WiFi
  connectWiFi();
}

void loop() {
  // Cek apakah NodeMCU terhubung ke WiFi
  if (WiFi.status() == WL_CONNECTED) {
    // Baca data dari Arduino
    if (arduino.available()) {
      String data = arduino.readStringUntil('#'); // Data diakhiri dengan tanda #
      Serial.println("Data received from Arduino: " + data);

      if (data.length() > 0) {
        // Pecah data menjadi tiga bagian: suhu, gas, dan api
        String temperature = extractValue(data, "temperature");
        String gas = extractValue(data, "gas");
        String flame = extractValue(data, "flame");

        // Kirim setiap data ke server API Laravel sesuai topik
        if (temperature != "") {
          sendDataToAPI(sensorIdentity, "sensors/suhu", temperature);
        }
        if (gas != "") {
          sendDataToAPI(sensorIdentity, "sensors/gas", gas);
        }
        if (flame != "") {
          sendDataToAPI(sensorIdentity, "sensors/api", flame);
        }
      }
    }
  }

  delay(10000); // Tunggu 10 detik sebelum mengirim ulang data
}

// Fungsi untuk koneksi WiFi
void connectWiFi() {
  WiFi.begin(ssid, password);
  Serial.print("Connecting to WiFi...");
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  Serial.println("\nConnected to WiFi");
}

// Fungsi untuk mengirim data ke server API menggunakan HTTP POST
void sendDataToAPI(int sensorId, const String& topic, const String& value) {
  HTTPClient http;
  WiFiClient client;

  String url = String(serverUrl) + "/" + String(sensorId); // Membuat URL lengkap dengan ID sensor
  http.begin(client, url); // Memulai koneksi ke server Laravel
  http.addHeader("Content-Type", "application/json"); // Set Header untuk JSON

  // Membuat payload data yang ingin dikirimkan
  String payload = "{\"topic\": \"" + topic + "\", \"value\": " + value + "}";

  // Mengirim request POST
  int httpResponseCode = http.POST(payload);

  // Cek response dari server
  if (httpResponseCode > 0) {
    String response = http.getString(); // Ambil response dari server
    Serial.println("Response from server: " + response);
  } else {
    Serial.println("Error sending POST: " + String(httpResponseCode));
  }

  http.end(); // Menutup koneksi
}

// Fungsi untuk mengekstrak nilai dari string JSON yang diterima dari Arduino
String extractValue(const String& data, const String& key) {
  int startIndex = data.indexOf("\"" + key + "\":");
  if (startIndex == -1) return ""; // Tidak ditemukan

  startIndex += key.length() + 3; // 3 karena ": mengikuti kunci
  int endIndex = data.indexOf(",", startIndex);
  if (endIndex == -1) endIndex = data.indexOf("}", startIndex);

  return data.substring(startIndex, endIndex);
}
