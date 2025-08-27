import asyncio
import websockets
import json
import requests

async def request_service():
    uri = "ws://localhost:8080"
    
    async with websockets.connect(uri) as websocket:
        while True:
            try:
                # Automatically get the current location using ip-api.com
                response = requests.get("http://ip-api.com/json/")
                if response.status_code == 200:
                    location = response.json()
                    latitude = location.get("lat")
                    longitude = location.get("lon")
                    if latitude is None or longitude is None:
                        print("Unable to determine location")
                        continue
                else:
                    print("Unable to determine location")
                    continue

                # Request service type from the user
                print("Please specify the type of service you want to request:")
                print("1. Request an ambulance")
                print("2. Request a firetruck")
                request_type = int(input("Enter the option number (1 or 2): "))

                if request_type == 1:
                    action = 'request_ambulance'
                    user_name = input("Enter your name: ") or None
                    phone_number = input("Enter your phone number: ") or None
                    patient_name = input("Enter the patient's name: ") or None
                    age = input("Enter the patient's age: ")
                    age = int(age) if age else None
                    weight = input("Enter the patient's weight: ")
                    weight = float(weight) if weight else None
                    patient_condition = input("Enter the patient's condition: ") or None
                    relationship = input("Enter your relationship with the patient: ") or None
                    chronic_diseases = input("Enter any chronic diseases the patient has: ") or None

                    request_data = {
                        'action': action,
                        'latitude': latitude,
                        'longitude': longitude,
                        'user_name': user_name,
                        'phone_number': phone_number,
                        'patient_name': patient_name,
                        'age': age,
                        'weight': weight,
                        'patient_condition': patient_condition,
                        'relationship': relationship,
                        'chronic_diseases': chronic_diseases
                    }
                elif request_type == 2:
                    action = 'request_firetruck'
                    user_name = input("Enter your name: ") or None
                    phone_number = input("Enter your phone number: ") or None
                    type_of_place = input("Enter the type of place: ") or None

                    request_data = {
                        'action': action,
                        'latitude': latitude,
                        'longitude': longitude,
                        'user_name': user_name,
                        'phone_number': phone_number,
                        'type_of_place': type_of_place
                    }
                else:
                    print("Invalid request type")
                    continue

                await websocket.send(json.dumps(request_data))
                print(f"> {request_data}")

                while True:
                    response = await websocket.recv()
                    data = json.loads(response)
                    print(f"< {data}")

                    if 'error' in data:
                        print(f"Error: {data['error']}")
                        break

                    if data.get('action') == 'update_location':
                        print(f"Updated Location: Latitude {data['latitude']}, Longitude {data['longitude']}")
                        if 'message' in data:
                            print(data['message'])
                    else:
                        if request_type == 1:
                            print("\nAmbulance request received successfully.")
                        elif request_type == 2:
                            print("\nFiretruck request received successfully.")
            except websockets.exceptions.ConnectionClosed:
                print("Connection to the server closed.")
                break
            except Exception as e:
                print(f"An error occurred: {e}")
                continue

asyncio.run(request_service())
