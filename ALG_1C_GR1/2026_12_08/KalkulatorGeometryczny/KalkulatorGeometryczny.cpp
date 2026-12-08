#include <iostream>
using namespace std;

double poleProstokata(double bok_a, double bok_b) {
    double pole = bok_a * bok_b;
    return pole;
}

int main()
{
    cout << "Kalkulator geometryczny" << endl;
    cout << "1. Oblicz pole porostokata." << endl;
    int opcja;
    cout << "Wybierz: ";
    cin >> opcja;

    switch (opcja) {
    case 1:
        cout << "Podaj dlugosc boku a: ";
        double a, b;
        cin >> a;
        cout << "Podaj dlugosc boku b: ";
        cin >> b;
        cout << "Pole = " << poleProstokata(a, b) << endl;
        break;
    }
}