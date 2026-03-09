int A=0;

#define MOTOR1 8
#define MOTOR2 9
#define MOTOR3 10
#define MOTOR4 11
const int trigPin = 12;
const int echoPin = 13;
long duration;
int distance;
char incomingByte; 
void setup() {
  // put your setup code here, to run once:
pinMode(trigPin, OUTPUT); // Sets the trigPin as Output
pinMode(echoPin, INPUT);  // Sets the echoPin as Input
pinMode(MOTOR1,OUTPUT);
pinMode(MOTOR2,OUTPUT);
pinMode(MOTOR3,OUTPUT);
pinMode(MOTOR4,OUTPUT);
Serial.begin(9600);
delay(3000);
Serial.println("hello");
}

void loop() {
  // Clears the trigPin
  digitalWrite(trigPin, LOW);
  delayMicroseconds(2);
  // Sets the trigPin HIGH (active) for 10 microseconds
  digitalWrite(trigPin, HIGH);
  delayMicroseconds(10);
  digitalWrite(trigPin, LOW);
  // Reads the echoPin, returns the sound wave travel time in microseconds
  duration = pulseIn(echoPin, HIGH);
   // Calculating the distance
  distance = duration * 0.034 / 2;  // Speed of sound wave divided by 2 (go and back)

  // Displays the distance on the Serial Monitor
  Serial.print("Distance: ");
  Serial.print(distance);
  Serial.println(" cm");

  delay(500);
if( distance<=28)
{
  
  delay(100);
digitalWrite(MOTOR1,LOW);
digitalWrite(MOTOR2,LOW);
digitalWrite(MOTOR3,LOW);
digitalWrite(MOTOR4,LOW); 
Serial.println("stop");
delay(100);
}
  if (Serial.available() >=0) {
    // read the incoming byte:
    incomingByte = Serial.read();
if( incomingByte=='1')
{
  
 delay(100);
  digitalWrite(MOTOR1,HIGH);
digitalWrite(MOTOR2,LOW);
digitalWrite(MOTOR3,HIGH);
digitalWrite(MOTOR4,LOW); 
Serial.println("reverse");
 delay(100);
}

else if( incomingByte=='2')
{
  
  delay(100);
  digitalWrite(MOTOR1,LOW);
digitalWrite(MOTOR2,HIGH);
digitalWrite(MOTOR3,LOW);
digitalWrite(MOTOR4,HIGH); 
Serial.println("forword");
delay(100);
}
else if( incomingByte=='3')
{
  
  delay(100);
  digitalWrite(MOTOR1,LOW);
digitalWrite(MOTOR2,HIGH);
digitalWrite(MOTOR3,HIGH);
digitalWrite(MOTOR4,LOW);
delay(3000); 
digitalWrite(MOTOR1,LOW);
digitalWrite(MOTOR2,LOW);
digitalWrite(MOTOR3,LOW);
digitalWrite(MOTOR4,LOW);
Serial.println("Left"); 
delay(100);
}
else if(incomingByte=='4')
{
  
  delay(100);
  digitalWrite(MOTOR1,HIGH);
digitalWrite(MOTOR2,LOW);
digitalWrite(MOTOR3,LOW);
digitalWrite(MOTOR4,HIGH);
delay(3000); 
digitalWrite(MOTOR1,LOW);
digitalWrite(MOTOR2,LOW);
digitalWrite(MOTOR3,LOW);
digitalWrite(MOTOR4,LOW); 
Serial.println("Right");
delay(100);
}
else if( incomingByte=='0')
{
  
  delay(100);
  digitalWrite(MOTOR1,LOW);
digitalWrite(MOTOR2,LOW);
digitalWrite(MOTOR3,LOW);
digitalWrite(MOTOR4,LOW); 
Serial.println("stop");
delay(100);
}   

}  
}