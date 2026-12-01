#include <iostream>
using namespace std;

// Funkcja do obliczania wyniku na podsatwei podanego znaku
int obliczWynik(int liczba_1, int liczba_2, char operacja) {
    int wynik = 0;
    if (operacja == '+') {
        wynik = liczba_1 + liczba_2;
    }
    else if (operacja == '-') {
        wynik = liczba_1 - liczba_2;
    }
    else if (operacja == '*') {
        wynik = liczba_1 * liczba_2;
    }
    else if (operacja == '/') {
        if (liczba_2 != 0) {
            wynik = liczba_1 / liczba_2;
        }
        else {
            cout << "Nie mozna dzielic przez 0." << endl;
        }
    }
    else {
        cout << "Podaj poprawny znak operacji (+, -, *, /)" << endl;
    }

    return wynik;
}

// Funkcja wypisuje sformatowane działanie
void wypiszDzialanie(int liczba_1, int liczba_2, char operacja) {
    cout << liczba_1 << " " << operacja << " " << liczba_2 << " = " << obliczWynik(liczba_1, liczba_2, operacja) << endl;
}

int main()
{
    int liczba_1, liczba_2, wynik = 0;
    char operacja;

    cout << "Podaj pierwsza liczbe: ";
    cin >> liczba_1;
    cout << "Podaj druga liczbe: ";
    cin >> liczba_2;
    cout << "Podaj znak operacji: ";
    cin >> operacja;

    wypiszDzialanie(liczba_1, liczba_2, operacja);

    return 0;
}