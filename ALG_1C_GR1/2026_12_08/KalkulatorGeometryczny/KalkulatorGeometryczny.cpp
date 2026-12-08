#include <iostream>
using namespace std;

double poleProstokata(double bok_a, double bok_b) {
    double pole = bok_a * bok_b;
    return pole;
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

int main()
{
    cout << "Kalkulator geometryczny" << endl;
    cout << "1. Oblicz pole porostokata." << endl;
    cout << "2. Oblicz pole kwadratu." << endl;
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
    }
}