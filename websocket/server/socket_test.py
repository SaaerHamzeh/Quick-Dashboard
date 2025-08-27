# import asyncio
# import websockets

# async def test():
#     async with websockets.connect('wss://free.blr2.piesocket.com/v3/1?api_key=AIzaSyC5E7R3dYFWnQviWnITt84tn3wAGH6R7Cc&notify_self=1') as websocket:
#         await websocket.send("hello")
#         response = await websocket.recv()
#         print(response)  # مسافة بادئة صحيحة

# async def test1():
#     async with websockets.connect('wss://free.blr2.piesocket.com/v3/1?api_key=AIzaSyC5E7R3dYFWnQviWnITt84tn3wAGH6R7Cc&notify_self=1') as websocket:
#         await websocket.send("hello")
#         while True:
#             response = await websocket.recv()
#             print(response)

# # تنفيذ الدالة test1
# asyncio.get_event_loop().run_until_complete(test1())


# import asyncio
# import websockets
# import json

# async def test():
#     async with websockets.connect('ws://localhost:8081') as websocket:
#         await websocket.send("hello")
#         response = await websocket.recv()
#         print(response)

# async def test1():
#     async with websockets.connect('ws://localhost:8081') as websocket:
#         await websocket.send(json.dumps({
#             'type': 'request_ambulance',
#             'location': {
#                 'lat': 36.7128,
#                 'lng': 33.3360
#             }
#         }))
#         while True:
#             response = await websocket.recv()
#             print(response)

# # تنفيذ الدالة test1
# asyncio.get_event_loop().run_until_complete(test1())


import asyncio
import websockets
import json

async def send_request_ambulance():
    async with websockets.connect('ws://localhost:8081') as websocket:
        message = {
            'type': 'request_ambulance',
            'location': {
                'lat': 36.7128,
                'lng': 33.3360
            }
        }
        await websocket.send(json.dumps(message))
        print("Request for ambulance sent.")

asyncio.get_event_loop().run_until_complete(send_request_ambulance())
