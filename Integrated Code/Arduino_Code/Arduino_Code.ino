#include <SoftwareSerial.h>
#include <DHT.h>
#include <DHT_U.h>

// Definisi pin untuk sensor
#define FLAME_PIN A0
#define GAS_PIN A1
#define DHT_PIN 4

// Definisi threshold
#define TEMP_THRESHOLD 35.0 // Batas suhu dalam derajat Celsius
#define GAS_THRESHOLD 400 // Batas nilai gas, sesuaikan dengan kalibrasi sensor Anda
#define FLAME_THRESHOLD 500 // Batas nilai api untuk mendeteksi ada tidaknya api

// Definisikan objek untuk komunikasi serial dan sensor
SoftwareSerial nodemcu(2, 3); // RX, TX
DHT dht(DHT_PIN, DHT11);

float temp, ppm;
int flameValue;
String data;

void setup() {
  Serial.begin(9600);
  nodemcu.begin(115200);

  pinMode(FLAME_PIN, INPUT);
  pinMode(GAS_PIN, INPUT);

  dht.begin(); // Inisialisasi sensor DHT
}

void loop() {
  // Membaca suhu dari sensor DHT
  temp = dht.readTemperature();
  if (isnan(temp)) {
    temp = 0.00; // Nilai default jika pembacaan gagal
  }

  // Membaca nilai gas dari sensor
  int rawGas = analogRead(GAS_PIN);
  ppm = convertGasToPPM(rawGas); // Konversi nilai raw menjadi PPM

  // Membaca nilai api dari sensor
  flameValue = analogRead(FLAME_PIN);

  // Menampilkan pembacaan di Serial Monitor
  Serial.print("Temperature: ");
  Serial.println(temp);
  Serial.print("Gas: ");
  Serial.println(ppm);
  Serial.print("Flame Value: ");
  Serial.println(flameValue);

  // Membuat string data untuk dikirim ke NodeMCU
  data = "{\"temperature\":" + String(temp) + ", \"gas\":" + String(ppm) + ", \"flame\":" + String(flameValue) + "}";
  Serial.println(data);
  // Kirim data ke NodeMCU
  nodemcu.print(data + "#");  

  Serial.println("--------------------");
  
  delay(1000); // Tunggu 1 detik sebelum membaca ulang
}

// Fungsi untuk mengonversi nilai gas raw menjadi PPM
float convertGasToPPM(int rawValue) {
  // Implementasikan konversi sesuai dengan spesifikasi sensor dan kalibrasi
  return rawValue * 0.1; // Sesuaikan dengan konversi yang sesuai
}
