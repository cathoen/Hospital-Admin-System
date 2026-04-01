import os
cwd = os.getcwd() # This fn will return the Current Working Directory
print("Current working directory:", cwd)

print(os.path.abspath(os.path.join(os.path.dirname(cwd), '..', '..', '..', 'storage', 'app', 'test.txt')))
