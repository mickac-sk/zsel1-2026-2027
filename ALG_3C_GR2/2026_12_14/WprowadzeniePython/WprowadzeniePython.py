# Wstęp
# imie = "Anna"
# wiek = 16

# print(wiek)
# print(imie)
# print(wiek + wiek)
# print(imie + imie)
# print(imie + str(wiek))
# print(f"Witaj {imie}. Masz {wiek} lat")

# Instrukcje warunkowe
 
# punkty = 86

# if punkty >= 90:
#     print("Celujący")
# elif punkty >= 75:
#     print("Bardzo dobry")
# else:
#     print("Do poprawy")

# Tablice

# owoce = ["jabłko", "pomarańcza", "banan"]

# print(owoce)

# for owoc in owoce:
#     print(owoc)

# for i in range(1, 11):
#     print(i)

# Funkcje

# def dodaj(a, b):
#     return a + b

# print(dodaj(5.14, 9))

# a = int(input("Podaj liczbe: "))
# b = int(input("Podaj liczbe: "))

# print(a + b)

# OOP - podstawy

# class Test:
#     def __init__(self, imie, wiek):
#         self.imie = imie
#         self.wiek = wiek

#     def przedstaw_sie(self):
#         print(f"Witaj {self.imie}. Masz {self.wiek} lat.")

# osoba = Test("Anna", 14)
# osoba.przedstaw_sie()


# wyjątki

# try:
#     liczba = int("45")
# except ValueError as w:
#     print(f"Błąd: {w}")
# finally:
#     print("Koniec operacji")


# Słowniki
# osoby = {
#     "imie": "Jan",
#     "wiek": 30,
#     "miasto": "Warszawa"
# }

# print(osoby["miasto"])

# Program, który pobiera od użytkownika odległośc w metrach i wypisuje odległości w kilometrach, calach i stopach. Każde przeliczenie napisać jako osobna funkcja.

# def na_kilometry(odleglosc_metry):
#     return odleglosc_metry / 1000

# def na_cale(odleglosc_metry):
#     return odleglosc_metry * 39.3701

# def na_stopy(odleglosc_metry):
#     return odleglosc_metry * 3.28084


# try:
#     metry = float(input("Podaj odległośc w metrach: "))

#     if metry < 0:
#         raise ValueError("Odległość nie może być ujemna")

#     print(f"{metry}m to {na_kilometry(metry)}km")
#     print(f"{metry}m to {na_cale(metry)}in")
#     print(f"{metry}m to {na_stopy(metry)}ft")
# except ValueError as w:
#     print(f"Błąd: {w}")
# except Exception as e:
#     print(f"Nieoczekiwany błąd: {e}")

# Uzytkownik podaje temp w *C. Program ma przeliczyć na K i na *F

def na_F(temp_c):
    return (temp_c * 1.8) + 32

def na_K(temp_c):
    return te