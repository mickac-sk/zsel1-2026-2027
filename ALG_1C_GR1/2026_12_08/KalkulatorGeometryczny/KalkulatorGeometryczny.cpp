#include <iostream>
using namespace std;

double poleProstokata(double bok_a, double bok_b) {
    double pole = bok_a * bok_b;
    return pole;
}

double obwodProstokata(double bok_a, double bok_b) {
    double obwod = 2 * bok_a + 2 * bok_b;
    return obwod;
}

void obliczPoleProstokata() {
    double a, b;
    cout << "Podaj dlugosc boku a: ";
    cin >> a;
    cout << "Podaj dlugosc boku b: ";
    cin >> b;
    double wynik = poleProstokata(a, b);
    cout << "Pole prostokata = " << wynik << endl;
}

void obliczPoleKwadratu() {
    double a;
    cout << "Podaj dlugosc boku: ";
    cin >> a;
    cout << "Pole kwadratu = " << poleProstokata(a, a) << endl;
}

void obliczObwodProstokata() {
    double a, b;
    cout << "Podaj dlugosc boku a: ";
    cin >> a;
    cout << "Podaj dlugosc boku b: ";
    cin >> b;
    cout << "Obwod prostokata = " << obwodProstokata(a, b) << endl;
}

int main()
{
    cout << "Kalkulator geometryczny" << endl;
    cout << "1. Oblicz pole porostokata." << endl;
    cout << "2. Oblicz pole kwadratu." << endl;
    cout << "3. Oblicz obwod prostokata." << endl;
    int opcja;
    cout << "Wybierz: ";
    cin >> opcja;

    switch (opcja) {
    case 1:
        obliczPoleProstokata();
        break;
    case 2:
        obliczPoleKwadratu();
        break;
    case 3:
        obliczObwodProstokata();
        break;
    }
}