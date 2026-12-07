# litera : numer ASCII

def przesunOKluczLitere(litera, klucz):
    tmp = ord(litera) - ord("A")
    tmp = tmp + klucz
    tmp = tmp % 26
    tmp = tmp + ord("A")
    return chr(tmp)

a = przesunOKluczLitere("Z", 3)
print(a)

#for nr_ascii in range(ord('A'), ord('Z') + 1):
#    print(chr(nr_ascii) + ": " + str(ord(chr(nr_ascii))))

#for nr_ascii in range(ord('a'), ord('z') + 1):
#    print(chr(nr_ascii) + ": " + str(ord(chr(nr_ascii))))