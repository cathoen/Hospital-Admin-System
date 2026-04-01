import mysql.connector
from datetime import datetime

def get_connection():
    return mysql.connector.connect(
  host="127.0.0.1",
  user="root",
  password="",
  database="projek_kb"
)

# mydb = mysql.connector.connect(
#   host="127.0.0.1",
#   user="root",
#   password="",
#   database="projek_kb"
# )

# cursor = mydb.cursor()
#
# # Use the cursor to execute a query
# cursor.execute("SELECT * FROM bangsals")
#
# # Fetch all the rows from the executed query
# result = cursor.fetchall()
#
# # Print the result with formatted dates
# for row in result:
#     formatted_row = (
#         row[0],  # Assuming first column is an ID
#         row[1],  # Assuming second column is a name
#         row[2].strftime('%Y-%m-%d %H:%M:%S') if isinstance(row[2], datetime) else row[2],  # Format the datetime if it is a datetime object
#         row[3].strftime('%Y-%m-%d %H:%M:%S') if isinstance(row[3], datetime) else row[3],  # Format the datetime if it is a datetime object
#     )
#     print(formatted_row)
#
# # Close the cursor and connection
# cursor.close()
# mydb.close()
